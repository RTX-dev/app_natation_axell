<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="/script.js"></script>
    <title>ExoJs</title>
</head>
<body>
<button id="btnAsync">
    Async
</button>

<button id="btnFetch">
    Fetch
</button>

<input id="input" type="text"/>
<div id="posts"></div>

<script>document.getElementById("btnAsync").addEventListener("click", chargerPostAvecAsync)
    document.getElementById("btnFetch").addEventListener("click", chargerPostAvecFetch)
    document.getElementById("input").addEventListener("input", Chargeradresse)

</script>
</body>
</html>
