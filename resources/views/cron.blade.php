<html>
<head>
    <title>Cron</title>
</head>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
<body>
<h1>Cron page</h1>
<script type="text/javascript">
    setInterval(function () {
        var url = '{{url("/cron")}}';
        $.get(url, function (data) {
            console.log(data);
        });
    }, 60000);//2 sec
</script>
</body>
</html>