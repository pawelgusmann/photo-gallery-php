    <title>Galeria</title>
</head>
<body>
    
<h1>Galeria zdjęć</h1>
<a href="/">Strona główna</a>
<a href="/upload">Przesyłanie plików</a>


<div class="gallery">
    <?php foreach ($images as $image): ?>
        <a href="<?php echo htmlspecialchars($image['watermarkedPath']); ?>" data-title="<?php echo htmlspecialchars($image['title']); ?>" data-author="<?php echo htmlspecialchars($image['author']); ?>">
            <img src="<?php echo htmlspecialchars($image['thumbnailPath']); ?>" alt="">
        </a>
    <?php endforeach; ?>
</div>

<div class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
    <?php endfor; ?>
</div>

<div id="myModal" class="modal">
    <span class="close">&times;</span>
    <img class="modal-content" id="img01">
    <div id="caption"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var modal = document.getElementById("myModal");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");

    document.querySelectorAll('.gallery a').forEach(function(element) {
        element.addEventListener('click', function(event) {
            event.preventDefault();
            modal.style.display = "block";
            modalImg.src = this.href;
            captionText.innerHTML = "Tytuł: " + this.getAttribute('data-title') + "<br>Autor: " + this.getAttribute('data-author');
        });
    });

    var span = document.getElementsByClassName("close")[0];
    span.onclick = function() {
        modal.style.display = "none";
    }
});
</script>