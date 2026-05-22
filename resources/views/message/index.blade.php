<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>Message Sample</title>
</head>
<body>
    <main>
        <h1>メッセージ</h1>
        <form action="/messages" method="POST">
            @csrf
            <input rype="text" name="body">
            <input type="submit" valu="投稿">
        </form>
        <hr>
        <ul>
            @foreach ($messages as $message)
{{--             <li>{{ $message->body }}</li>
            <li>{!! $message->body !!}</li>
            <a href="{{ $message->body }}">{{ $message->body }}</a> --}}
                <li>
                    {{ $message->body }}
                    <a href="/messages/{{ $message->id }}/delete">
                        削除
                    </a>
                </li>
            @endforeach
        </ul>
    </main>
</body>
</html>