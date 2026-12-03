<?php
class UserDao{
public function getUser(){
    return " Yacine";
}
}
$userDao = new UserDao();
echo $userDao->getUser();
?>