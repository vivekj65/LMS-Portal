<?php

class Auth{
    public static function user() {

        try{
                     return (object) [
            'id' => 1, // Example user ID
            'name' => 'John Doe', // Example user name
            'email' => 'john.doe@example.com' // Example user email
        ];
        }
        // This method should return the currently authenticated user.
        // For example, it could return an instance of a User model.
        // This is just a placeholder implementation.
        catch(Exception $e){

            echo $e->getMessage();
        }
    }
}

    ?>