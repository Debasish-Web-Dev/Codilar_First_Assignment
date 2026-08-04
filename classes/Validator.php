<?php
class Validator
{
    private $errors = [];
    public function required($field, $value)
    {
        if (trim($value) === "") {
            $this->errors[$field] = ucfirst($field) . " is required.";
        }
        return $this;
    }
    public function email($field, $value)
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "Invalid email address.";
        }
        return $this;
    }
    public function minLength($field, $value, $length)
    {
        if (strlen($value) < $length) {
            $this->errors[$field] = ucfirst($field) . " must be at least {$length} characters.";
        }
        return $this;
    }
    // public function maxLength($field, $value, $length)
    // {
    //     if (strlen($value) > $length) {
    //         $this->errors[$field] = ucfirst($field) . " must not exceed {$length} characters.";
    //     }
    //     return $this;
    // }
    // public function match($field, $value, $compareValue, $message = "Values do not match.")
    // {
    //     if ($value !== $compareValue) {
    //         $this->errors[$field] = $message;
    //     }
    //     return $this;
    // }
    public function hasErrors()
    {
        return !empty($this->errors);
    }
    // public function getErrors()
    // {
    //     return $this->errors;
    // }
    public function firstError()
    {
        return reset($this->errors);
    }
    public function clear()
    {
        $this->errors = [];
        return $this;
    }
}