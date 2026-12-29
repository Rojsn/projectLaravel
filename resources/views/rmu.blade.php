<!DOCTYPE html>
<html>
<head>
    <title>Region Information</title>
</head>
<body>
    @foreach($schools as $school)
    <h2>{{ $school->name }}</h2>
    <p>Address: {{ $school->address }}</p>
    <p>Points: {{ $school->points }}</p>

    <hr>
@endforeach

</body>
</html>


