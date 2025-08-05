<?php 
include("classes/user.php");

$user = new User("localhost", "root", "", "authoop58");

var_dump($user->getAll());
var_dump($user->getById(1));

$user->create([
    'name' => 'Amee',
    'username' => 'Batman',
    'password' => '2008'
]);

$user->update()
?>
