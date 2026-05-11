<table border="1">
    <tr>
        <td>カテゴリ</td>
        <td>書籍名</td>
        <td>価格</td>
    </tr>
    @foreach($books as $book)
        <!-- <tr> -->
        <tr @if ($loop->even) style="background:#EEE" @endif>
            <td>{{ $book->category->title }}</td>
            <td>{{ $book->title }}</td>
            <td>{{ $book->price }}</td>
        </tr>
    @endforeach
</table>