<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>時間割</title>
</head>
<body>
    <section>
        <h1>区画１ 月曜日の授業</h1>
        <thead>
            <th>時限</th>
            <th>授業名</th>
            <th>担当教員</th>
            <th>教室</th>
        </thead>

        <tbody>
            @foreach ($mondayCourses as $mondayCourse)
                <tr>
                    <td>{{ $mondayCourse->period }}</td>
                    <td>{{ $mondayCourse->name }}</td>
                    <td>{{ $mondayCourse->teacher }}</td>
                    <td>{{ $mondayCourse->room }}</td>
                </tr>
            @endforeach
        </tbody>
    </section>

    <section>
        <h1>区画２ 必修科目</h1>
        <thead>
            <th>授業名</th>
            <th>単位数</th>
        </thead>
        <tbody>
            @foreach ($requiredCourses as $requiredCourse)
                <tr>
                    <td>{{ $requiredCourse->name }}</td>
                    <td>{{ $requiredCourse->credits }}</td>
                </tr>
            @endforeach
        </tbody>
    </section>
    
</body>
</html>