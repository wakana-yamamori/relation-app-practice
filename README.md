# relation-app-practice

## 概要

COACHTECH 教材 Tutorial 9-5「リレーション ハンズオン演習」で作成した成果物です。

投稿の一覧を表示、投稿の詳細を表示、タグによる絞り込みを作成しました。

## 使用技術

- PHP 8.x
- Laravel 10.x
- Eloquent ORM（hasMany / belongsTo / belongsToMany）
- MySQL

## 学んだこと

- Tinkerで修正
- 1対多（hasMany / belongsTo）と多対多（belongsToMany）のリレーションを定義し、関連データを取得する方法
- Eager Loading（with()）と withCount() を使ってN+1問題を抑えつつ、コメント数やタグを効率よく取得する仕組み
- whereHas() を使って関連するタグ名から投稿を絞り込むクエリの書き方

## 動作確認

- Dockerコンテナの起動とマイグレーションの実行
    ```bash
    ./vendor/bin/sail up -d
    ./vendor/bin/sail artisan migrate
    ```
- Tinkerを使用して、投稿・コメント・タグのテストデータを登録
- http://localhost/postsにアクセスして、以下を確認
    - 投稿一覧にタイトル・コメント数・タグが表示されること
    - タグをクリックすると、該当するタグの投稿のみに絞り込まれること
    - 投稿タイトルをクリックすると詳細画面に移り、本文とコメント一覧が表示されること
- スクリーンショット
  <img width="1470" height="956" alt="スクリーンショット 2026-12-08 6 32 33" src="https://github.com/user-attachments/assets/e611b5ed-e31b-4de8-a618-6fc0af15e1fc" />
  <img width="1470" height="956" alt="スクリーンショット 2026-12-08 6 33 00" src="https://github.com/user-attachments/assets/028198b4-d0ab-498d-858d-e23698bdb703" />
  <img width="1470" height="956" alt="スクリーンショット 2026-12-08 22 18 09" src="https://github.com/user-attachments/assets/bdf01d3d-e90b-43a1-b032-533c74616243" />
