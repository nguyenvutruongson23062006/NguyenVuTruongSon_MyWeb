<?php
declare(strict_types=1);

class User
{
    public ?int $id = null;
    public string $fullName;
    public string $username;
    public string $email;
    public ?string $phone = null;
    public ?string $address = null;
    public ?string $avatar = null;
    public string $role = 'customer';
    public int $status = 1;
    public ?string $createdAt = null;
    public ?string $updatedAt = null;

    public function __construct(string $fullName, string $username, string $email)
    {
        $this->fullName = $fullName;
        $this->username = $username;
        $this->email = $email;
    }
}
