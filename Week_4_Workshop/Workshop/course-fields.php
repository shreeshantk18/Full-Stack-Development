<form method="post" action="add.php" class="course-form">
<?php if (!empty($inModal)): ?><input type="hidden" name="return_home" value="1"><?php endif; ?>
<label>Course title <input name="course_title" maxlength="120" required value="<?= escapeText($values['course_title']) ?>"></label>
<label>Description <textarea name="description" required><?= escapeText($values['description']) ?></textarea></label>
<label>Category <select name="category_id" required><option value="">Choose category</option>
<?php foreach ($categories as $cat): ?><option value="<?= (int)$cat['category_id'] ?>" <?= (int)$cat['category_id'] === (int)$values['category_id'] ? 'selected' : '' ?>><?= escapeText($cat['category_name']) ?></option><?php endforeach; ?>
</select></label>
<label>Level <select name="level" required>
<?php foreach (['Beginner','Intermediate','Advanced'] as $level): ?><option <?= $level === $values['level'] ? 'selected' : '' ?>><?= escapeText($level) ?></option><?php endforeach; ?>
</select></label>
<label>Duration in weeks <input type="number" name="duration_weeks" min="1" max="255" required value="<?= escapeText($values['duration_weeks']) ?>"></label>
<label>Choose a built-in cover
<select id="cover-choice">
<option value="">Choose a cover or enter a URL below</option>
<option value="covers/web.svg">Web Development</option>
<option value="covers/java.svg">Java Programming</option>
<option value="covers/science.svg">Computer Science</option>
<option value="covers/study.svg">Study Skills</option>
</select></label>
<label>Image URL <input id="image-url" name="image_url" maxlength="500" value="<?= escapeText($values['image_url']) ?>"></label>
<div class="image-preview"><img id="image-preview" alt="Image preview" hidden><p id="image-status">Paste a direct image URL to preview it.</p></div>
<label>Image description <input name="image_alt" maxlength="200" value="<?= escapeText($values['image_alt']) ?>"></label>
<button type="submit"><?= escapeText($button) ?></button> <?php if (!empty($inModal)): ?><button type="button" onclick="document.getElementById('add-course-dialog').close()">Cancel</button><?php else: ?><a href="courses.php">Cancel</a><?php endif; ?>
</form>
<script>
const input = document.getElementById('image-url');
const preview = document.getElementById('image-preview');
const statusText = document.getElementById('image-status');
function updatePreview() {
  const url = input.value.trim();
  preview.hidden = true;
  if (!url) { preview.removeAttribute('src'); statusText.textContent = 'Paste a direct image URL to preview it.'; return; }
  statusText.textContent = 'Loading preview…';
  preview.src = url;
}
preview.onload = () => { preview.hidden = false; statusText.textContent = 'Image preview loaded.'; };
preview.onerror = () => { preview.hidden = true; statusText.textContent = 'Image could not load. Use the direct image address, such as a link ending in .jpg or .png.'; };
const cover = document.getElementById('cover-choice');
cover.value = input.value;
cover.addEventListener('change', () => {
  if (cover.value) { input.value = cover.value; updatePreview(); }
});
input.addEventListener('input', () => { cover.value = ''; updatePreview(); });
input.addEventListener('change', updatePreview);
updatePreview();
</script>
