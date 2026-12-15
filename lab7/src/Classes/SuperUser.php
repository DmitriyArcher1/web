<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс суперпользователя с дополнительной ролью.
 */
class SuperUser extends User
{
    /**
     * Роль пользователя.
     *
     * @var string
     */
    public string $role;

    /**
     * @param string $name Имя пользователя
     * @param string $login Логин пользователя
     * @param string $password Пароль пользователя
     * @param string $role Роль пользователя
     */
    public function __construct(string $name, string $login, string $password, string $role)
    {
        parent::__construct($name, $login, $password);
        $this->role = $role;
    }

    /**
     * Выводит информацию о суперпользователе, включая роль.
     *
     * @return void
     */
    public function showInfo(): void
    {
        parent::showInfo();
        echo "Роль: {$this->role}<br>";
    }
}
