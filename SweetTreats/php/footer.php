</main>
<footer class="site-footer">
    <p>&copy; <?= date('Y') ?> SweetTreats &ndash; easy homemade dessert and baking recipes.</p>
    <p><a href="index.php">Home</a> &middot; <a href="recipes.php">Recipes</a> &middot; <a href="search.php">Search</a> &middot; <a href="categories.php">Categories</a></p>
</footer>

<!-- Modal popup (recipe quick view and success messages), controlled by js/script.js -->
<div id="modal" class="modal" hidden>
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <button type="button" id="modalClose" class="modal-close" aria-label="Close">&times;</button>
        <h2 id="modalTitle"></h2>
        <p id="modalBody"></p>
    </div>
</div>
<button type="button" id="backTopBtn" class="back-top" hidden>Top</button>
<script src="js/script.js"></script>
</body></html>
