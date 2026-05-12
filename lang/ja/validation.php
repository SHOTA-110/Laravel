<?php
return[
    //エラーメッセージの設定
    'exists' => '正しい:attributeを選択してください。',
    'max' => [
        'numeric' => ':attributeは:max以下を入力してください。',
        'string' => ':attributeは:max文字以内で入力してください。',
    ],
    'min' =>[
        'numeric' => ':attributeは:min以上にしてください。',
        'string' => ':attributeは:min文字以上にしてください。',
    ],
    'numeric' => ':attributeは数値で入力してください。',
    'required' => ':attributeは必須入力です。',
    'unique' => ':attributeはすでに登録されています。',

    //キー名も日本語に変更
    'attributes' => [
        'category_id' => 'カテゴリ',
        'title' => 'タイトル',
        'price' => '価格',
        'author_ids' => '著作',
        'author_ids.*' => '著作',
    ],
];