<html>
    <head>
        <title></title>
    </head>
    <body>
        <form action="http://pazarcp.com/new/public/api/asad" method="post" enctype="multipart/form-data">
            @csrf
            <input type="file" name="image" >
            <input type="submit" value="save">
        </form>
    </body>
</html>