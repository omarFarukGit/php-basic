<?php
$name='omar';

$stars=5;

echo "My name is $name\n";
echo "I have $stars stars\n";

$skills = ['HTML', 'CSS', 'JavaScript', 'PHP', 'Python'];

$project=["title"=>"My Portfolio", "description"=>"This is my portfolio website.", "skills"=>$skills];

foreach($project as $key=>$value){
    if(is_array($value)){
        echo "$key: ".implode(", ", $value)."\n";
    }else{
        echo "$key: $value\n";
    }
}

function greet($name){
    echo "Hello, $name!\n";
}


class User{
    public function __construct( public $name){
        $this->name = $name;
    }   
}

$user = new User("Omar");
greet($user->name);

if($stars > 3){
    echo "You have a lot of stars!\n"; }
    else{
    echo "You have a few stars.\n";}