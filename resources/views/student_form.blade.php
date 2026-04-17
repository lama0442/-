<!DOCTYPE html>
<html>
<head>
    <title>Student Form</title>
</head>
<body>

<h2>نموذج إضافة طالب</h2>

<form action="{{ route('student.data') }}" method="POST">
    @csrf

    <label>رقم الطالب:</label>
    <input type="text" name="id"><br><br>

    <label>اسم الطالب:</label>
    <input type="text" name="name"><br><br>

    <label>الهاتف:</label>
    <input type="text" name="phone"><br><br>

    <button type="submit">إرسال</button>
</form>

</body>
</html>