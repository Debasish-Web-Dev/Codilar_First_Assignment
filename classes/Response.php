<?php
class Response
{
    public static function success($message, $data = [])
    {
        return array_merge(
            [
                "status" => "success",
                "message" => $message
            ],
            $data
        );
    }
    public static function error($status, $message)
    {
        return [
            "status" => $status,
            "message" => $message
        ];
    }
}