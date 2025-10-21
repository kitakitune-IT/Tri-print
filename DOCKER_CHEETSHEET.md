docker-compose up -d
ドッカーのコンテナを起動して動かすよ
その日の開発開始時に打ち込もう

docker-compose down
コンテナを停止してメモリを開放するよ
その日、その時点の開発終了時で打ち込もう

docker-compose restart
コンテナを再起動するよ
調子が悪かったり、設定変更を反映する時に使うよ

docker-compose up -d --build
イメージを再起動、コンテナを再構築して起動するよ
Dockerfileを編集したら絶対打とう

docker logs [サービス名]
コンテナのログを確認することができるよ
エラーメッセージなど、何が起こっているかを確認するために使える、多分いっぱい使う

docker-compose logs db

docker-compose down -v
これは使用注意
データベースを初期化するらしい
init.sqlを編集、つまりデータベースの形が変更されたときに使うことになるよ

docker-compose exec db bash //bashに入る
mysql -u root -p'root_password' tri_print_db　//dbに入る
