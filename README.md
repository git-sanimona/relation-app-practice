# relation-app-practice

## 概要

COACHTECH 教材 Tutorial 9-5「リレーション ハンズオン演習」で作成した成果物です。
リレーションを使ったブログシステムの投稿一覧ページと投稿詳細ページを作成しました。

## 使用技術

- PHP 8.x
- Laravel 10.x
- Eloquent ORM（hasMany / belongsTo / belongsToMany）
- MySQL
- GitHub

## 学んだこと

- 一対多や多対多のリレーションをモデルでhasMany()とbelongsToMany()を使って定義しました。
  -Eager Loadingをコントローラーでwith()を使い関連するテーブルを事前に読み込みN+1問題を回避するようにしました。
  -Tinkerでのテストデータ作成を行い、間違ったコメントを入れてしまいましたがTinkerでComment::find()で目的のコメントを読み取り修正することができました。

## 動作確認

アクセスして動作確認　http://localhost/posts
