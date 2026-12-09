```html
<form action="create.php" method="POST">
    <div class="form-group">
        <label for="title">Назва завдання:</label>
        <input type="text" id="title" name="title" required>
    </div>

    <div class="form-group">
        <label for="description">Опис завдання:</label>
        <textarea id="description" name="description" rows="4"></textarea>
    </div>

    <div class="form-group">
        <label for="priority">Пріоритет:</label>
        <select id="priority" name="priority">
            <option value="Low">Low</option>
            <option value="Medium" selected>Medium</option>
            <option value="High">High</option>
        </select>
    </div>

    <button type="submit">Зберегти</button>
</form>
```
![Результат](Screenshot_4..png)