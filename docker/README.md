# Docker環境の立ち上げ方
## Docker環境の構築
### 事前確認
初期インストールを行う場合、`config.inc.php`を削除、またはリネームしておいてください。
```bash
mv config.inc.php config.inc.php.bak
```
### コンテナを立ち上げる
```bash
docker-compose up
```

## composer installの実行
```bash
# Dockerコンテナにログインして、Composerで関連ファイルをInstallする
docker ps
docker exec -it [container_id] bash
# ここからコンテナ内
cd /var/www/html/
composer install
```

## フロントエンドアセット・WebComponentsのビルド
パッケージ管理は pnpm です。`pnpm: command not found` になる場合は、イメージが古いので `docker compose build php` で作り直してください。
`node_modules` を作り直すかの確認が出たら `y` で進めます（TTY が無い場合は `CI=true pnpm install --frozen-lockfile`）。

```bash
# Dockerコンテナ内で実行
cd /var/www/html
pnpm install --frozen-lockfile
pnpm build

cd /var/www/html/assets/react-web-components
pnpm install --frozen-lockfile
pnpm build
```

## F-RevoCRMのインストール
1. ブラウザで `http://localhost` へアクセス
1. 指示に従って必要情報を入力
1. DBへのアクセスは以下の情報を用いる
```
host: db
user: root
password: docker
```
※詳細は`docker-compose.yml`に記載されています。

