<form method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="cv" required>
    <button type="submit">Apply</button>
</form>
