<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>授業登録</title>
</head>
<body>
    <h1>授業登録</h1>

    <form action="/entries" method="POST">
        @csrf

        <div>
            <label>曜日</label>
            <input type="number" name="day">
        </div>

        <div>
            <label>時限</label>
            <input type="number" name="period">
        </div>

        <div>
            <label>授業名</label>
            <input type="text" name="title">
        </div>

        <div>
            <label>教室</label>
            <input type="text" name="room">
        </div>

        <button type="submit">登録する</button>
    </form>
</body>
</html>