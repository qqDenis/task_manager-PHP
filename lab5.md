$tasks = [
        [
            'id' => 1,
            'title' => 'Виконати лабораторну роботу №5',
            'priority' => 'High',
            'is_completed' => false
        ],
        [
            'id' => 2,
            'title' => 'Вивчити основи PHP та принципи декомпозиції коду',
            'priority' => 'Medium',
            'is_completed' => true
        ],
        [
            'id' => 3,
            'title' => 'Підготувати звіт до лабораторної роботи',
            'priority' => 'Low',
            'is_completed' => false
        ],
        [
            'id' => 4,
            'title' => 'Налаштувати локальний сервер',
            'priority' => 'High',
            'is_completed' => true
        ],
        [
            'id' => 5,
            'title' => 'Прочитати документацію про масиви в PHP',
            'priority' => 'Medium',```
            'is_completed' => false
        ],
    ];

    <ul>
            <?php foreach ($tasks as $task): ?>
                <li class="<?= $task['is_completed'] ? 'task-done' : 'task-pending' ?>">
                    <?= formatTitle($task['title'], 21) ?>
                    <?php if ($task['is_completed']): ?>
                        ✔️ Завдання виконано
                    <?php else: ?>
                        🕒 В процесі
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
![Результат](Screenshot_12.png)