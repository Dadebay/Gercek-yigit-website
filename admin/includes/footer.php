    </main>
</div>
<script src="./assets/js/bootstrap.bundle.min.js"></script>
<script>window.adminText = <?= json_encode(array_combine($words = ['Actions', 'Edit', 'Delete', 'Nothing here yet.', 'Search this list', 'Some fields are empty', 'Content language', 'Images', 'Image', 'Previous', 'Next', 'Showing _START_ to _END_ of _TOTAL_', 'Nothing found.', '(filtered from _MAX_)'], array_map('__', $words)), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;</script>
<script src="./assets/js/admin.js?v=20261223c"></script>
</body>
</html>
