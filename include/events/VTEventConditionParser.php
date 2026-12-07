<?php

/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  F-RevoCRM Open Source
 * The Initial Developer of the Original Code is F-RevoCRM.
 * Portions created by thinkingreed are Copyright (C) F-RevoCRM.
 * All Rights Reserved.
 ************************************************************************************/

require_once __DIR__ . '/VTEventConditionSymbol.php';

/**
 * イベントハンドラの登録条件（vtiger_eventhandlers.cond）を読む字句解析・構文解析。
 *
 * もとは ANTLR 3 で作った VTEventConditionParserLexer / VTEventConditionParserParser と
 * libraries/antlr で読んでいた。書き方と読んだ結果（木）は同じにしてある:
 *
 *   statement := SYMBOL '==' STRING
 *              | SYMBOL IN '[' STRING (',' STRING)* ']'
 *
 *   SYMBOL  := [A-Za-z][0-9A-Za-z_]*  |  '`' [^`]+ '`'（囲みの ` も名前に含める）
 *   IN      := [Ii][Nn]（後ろに [0-9A-Za-z_] が続くときは SYMBOL）
 *   STRING  := "'" [^']+ "'"（中身は stripcslashes する）
 *   空白（タブ・改行・CR・スペース）は読み飛ばす。INTEGER・ELEMENT_ID（数字 x 数字）・'.' も
 *   字句としては読めるが、構文には出てこない。
 *   statement のあとに続く字句は見ない（字句として読めることだけを確かめる）。
 *
 * 読めない条件で投げる例外は、もとの実装（の不具合）が投げていたものと種類・メッセージを同じにしてある。
 * もとの実装は、字句解析を全部すませてから構文解析をする。字句の誤りが先に見つかる。
 *   - 字句の誤り（読めない文字、空の文字列 ''、`` など）: Exception「The condition you provided is invalid」
 *   - 字句の途中の不一致（'=' が 1 つ、文字列の中の ''、閉じていない文字列・`）:
 *     ArgumentCountError（AntlrLexer::recover() を引数 1 つで呼んでいたため）
 *   - 構文の誤り: TypeError（字句に行番号が入らず、Exception::$line に null を入れていたため）
 *     ただし、期待した字句が 1 つ先にあるときは Error（未定義のクラス UnwantedTokenException を作ろうとしていたため）
 */
final class VTEventConditionParser
{
    private const T_EQ = 'EQ';
    private const T_LBRACKET = 'LBRACKET';
    private const T_COMMA = 'COMMA';
    private const T_RBRACKET = 'RBRACKET';
    private const T_IN = 'IN';
    private const T_INTEGER = 'INTEGER';
    private const T_STRING = 'STRING';
    private const T_SYMBOL = 'SYMBOL';
    private const T_DOT = 'DOT';
    private const T_ELEMENT_ID = 'ELEMENT_ID';
    private const T_EOF = 'EOF';

    /** もとの実装で、字句の途中の不一致を起こしていた行（libraries/antlr/AntlrLexer.php） */
    private const LINE_MATCH_STRING = 134;
    private const LINE_MATCH_CHAR = 154;

    private string $input;

    private int $length;

    private int $pos = 0;

    /** @var list<array{type: string, text: string}> */
    private array $tokens = [];

    private int $index = 0;

    private function __construct(string $input)
    {
        $this->input = $input;
        $this->length = strlen($input);
    }

    /**
     * 条件を読んで木にする。
     *
     * @return array{0: '=='|'in', 1: VTEventConditionSymbol, 2: string|array<int, string>}
     */
    public static function parse(string $condition): array
    {
        $parser = new self($condition);
        $parser->tokenize();

        return $parser->statement();
    }

    // ---- 字句解析 ----

    private function tokenize(): void
    {
        while ($this->pos < $this->length) {
            $start = $this->pos;
            $type = $this->nextToken();
            if ($type !== null) {
                $this->tokens[] = ['type' => $type, 'text' => substr($this->input, $start, $this->pos - $start)];
            }
        }
    }

    /**
     * 字句を 1 つ読む。空白は null を返す（読み飛ばす）。
     */
    private function nextToken(): ?string
    {
        $c = $this->input[$this->pos];
        switch (true) {
            case $c === "\t" || $c === "\n" || $c === "\r" || $c === ' ':
                while ($this->pos < $this->length && str_contains("\t\n\r ", $this->input[$this->pos])) {
                    $this->pos++;
                }

                return null;
            case $c === '=':
                $this->pos++;
                $this->expectChar('=', self::LINE_MATCH_STRING);

                return self::T_EQ;
            case $c === '[':
                $this->pos++;

                return self::T_LBRACKET;
            case $c === ',':
                $this->pos++;

                return self::T_COMMA;
            case $c === ']':
                $this->pos++;

                return self::T_RBRACKET;
            case $c === '.':
                $this->pos++;

                return self::T_DOT;
            case ctype_digit($c):
                return $this->number();
            case $c === "'":
                return $this->string();
            case $c === '`':
                return $this->quotedSymbol();
            case $c === 'i' || $c === 'I':
                $next = $this->peek(1);
                if ($next === 'n' || $next === 'N') {
                    $after = $this->peek(2);
                    if ($after === null || !self::isSymbolChar($after)) {
                        $this->pos += 2;

                        return self::T_IN;
                    }
                }

                return $this->symbol();
            case ctype_alpha($c):
                return $this->symbol();
            default:
                throw self::invalid();
        }
    }

    private function symbol(): string
    {
        $this->pos++;
        while ($this->pos < $this->length && self::isSymbolChar($this->input[$this->pos])) {
            $this->pos++;
        }

        return self::T_SYMBOL;
    }

    private function quotedSymbol(): string
    {
        $this->pos++;
        $end = strpos($this->input, '`', $this->pos);
        $end = $end === false ? $this->length : $end;
        if ($end === $this->pos) {
            throw self::invalid();
        }
        $this->pos = $end;
        $this->expectChar('`', self::LINE_MATCH_CHAR);

        return self::T_SYMBOL;
    }

    private function string(): string
    {
        $this->pos++;
        $count = 0;
        while ($this->pos < $this->length) {
            if ($this->input[$this->pos] === "'") {
                if ($this->peek(1) === "'") {
                    // もとの実装は '' を "\'\'"（\ と ' の 4 文字）と比べていたため、必ず不一致になる
                    throw self::recoverError(self::LINE_MATCH_STRING);
                }
                break;
            }
            $this->pos++;
            $count++;
        }
        if ($count === 0) {
            throw self::invalid();
        }
        $this->expectChar("'", self::LINE_MATCH_CHAR);

        return self::T_STRING;
    }

    private function number(): string
    {
        $this->digits();
        if ($this->peek(0) !== 'x') {
            return self::T_INTEGER;
        }
        $this->pos++;
        if ($this->digits() === 0) {
            throw self::invalid();
        }

        return self::T_ELEMENT_ID;
    }

    private function digits(): int
    {
        $start = $this->pos;
        while ($this->pos < $this->length && ctype_digit($this->input[$this->pos])) {
            $this->pos++;
        }

        return $this->pos - $start;
    }

    private function expectChar(string $char, int $line): void
    {
        if ($this->peek(0) !== $char) {
            throw self::recoverError($line);
        }
        $this->pos++;
    }

    private function peek(int $offset): ?string
    {
        $i = $this->pos + $offset;

        return $i < $this->length ? $this->input[$i] : null;
    }

    private static function isSymbolChar(string $c): bool
    {
        return ctype_alnum($c) || $c === '_';
    }

    // ---- 構文解析 ----

    /**
     * @return array{0: '=='|'in', 1: VTEventConditionSymbol, 2: string|array<int, string>}
     */
    private function statement(): array
    {
        $next = $this->la(2);
        if ($this->la(1) !== self::T_SYMBOL || ($next !== self::T_EQ && $next !== self::T_IN)) {
            throw self::syntaxError();
        }
        $symbol = new VTEventConditionSymbol($this->consume());
        $this->consume();
        if ($next === self::T_EQ) {
            return ['==', $symbol, $this->value()];
        }

        $this->match(self::T_LBRACKET);
        $list = ['list', $this->value()];
        while ($this->la(1) === self::T_COMMA) {
            $this->consume();
            $list[] = $this->value();
        }
        $this->match(self::T_RBRACKET);

        return ['in', $symbol, $list];
    }

    private function value(): string
    {
        $text = $this->match(self::T_STRING);

        return stripcslashes(substr($text, 1, strlen($text) - 2));
    }

    private function match(string $type): string
    {
        if ($this->la(1) === $type) {
            return $this->consume();
        }
        if ($this->la(2) === $type) {
            throw new \Error('Class "UnwantedTokenException" not found');
        }

        throw self::syntaxError();
    }

    private function la(int $k): string
    {
        return $this->tokens[$this->index + $k - 1]['type'] ?? self::T_EOF;
    }

    /**
     * @phpstan-impure
     */
    private function consume(): string
    {
        return $this->tokens[$this->index++]['text'];
    }

    // ---- もとの実装と同じ例外 ----

    private static function invalid(): \Exception
    {
        return new \Exception('The condition you provided is invalid');
    }

    private static function recoverError(int $line): \ArgumentCountError
    {
        return new \ArgumentCountError(sprintf(
            'Too few arguments to function AntlrLexer::recover(), 1 passed in %s on line %d and exactly 2 expected',
            dirname(__DIR__, 2) . '/libraries/antlr/AntlrLexer.php',
            $line,
        ));
    }

    private static function syntaxError(): \TypeError
    {
        return new \TypeError('Cannot assign null to property Exception::$line of type int');
    }
}
