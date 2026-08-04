<?php
class User
{
    private $conn;
    private $validator;
    private $session;
    public function __construct($connection)
    {
        $this->conn = $connection;
        $this->validator = new Validator();
        $this->session = new Session();
    }
    public function register($name, $email, $password)
    {
        $this->validator->clear();
        $this->validator
            ->required("name", $name)
            ->required("email", $email)
            ->required("password", $password)
            ->email("email", $email)
            ->minLength("password", $password, 6);
        if ($this->validator->hasErrors()) {
            return Response::error(
                "validation_error",
                $this->validator->firstError()
            );
        }
        if ($this->emailExists($email)) {
            return Response::error(
                "exists",
                "Email already exists."
            );
        }
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare(
            "INSERT INTO users(name,email,password) VALUES(?,?,?)"
        );
        $stmt->bind_param(
            "sss",
            $name,
            $email,
            $hashedPassword
        );
        if ($stmt->execute()) {
            return Response::success(
                "Registration successful."
            );
        }
        return Response::error(
            "database_error",
            "Registration failed."
        );
    }
    public function login($email, $password)
    {
        $this->validator->clear();
        $this->validator
            ->required("email", $email)
            ->required("password", $password)
            ->email("email", $email);
        if ($this->validator->hasErrors()) {
            return Response::error(
                "validation_error",
                $this->validator->firstError()
            );
        }
        $stmt = $this->conn->prepare(
            "SELECT * FROM users WHERE email = ?"
        );
        $stmt->bind_param(
            "s",
            $email
        );
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            return Response::error(
                "not_found",
                "Email not found."
            );
        }
        $user = $result->fetch_assoc();
        if (!password_verify($password, $user["password"])) {
            return Response::error(
                "wrong_password",
                "Incorrect password."
            );
        }
        $this->session->login($user);
        return Response::success(
            "Login successful.",
            [
                "user" => [
                    "id" => $user["id"],
                    "name" => $user["name"],
                    "email" => $user["email"]
                ]
            ]
        );
    }
    public function logout()
    {
        $this->session->logout();
        return Response::success(
            "Logout successful."
        );
    }
    public function emailExists($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );
        $stmt->bind_param(
            "s",
            $email
        );
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }
    // public function getUserById($id)
    // {
    //     $stmt = $this->conn->prepare(
    //         "SELECT id,name,email FROM users WHERE id = ?"
    //     );
    //     $stmt->bind_param("i",$id);
    //     $stmt->execute();
    //     return $stmt->get_result()->fetch_assoc();
    // }
}