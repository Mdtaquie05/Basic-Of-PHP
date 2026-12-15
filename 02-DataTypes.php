

<?php
class person{
    public string $name;
    public function sayHello(): string 
    {
        return "Hello, my name is " . $this->name;
    }
}
$obj = new person();
$obj->name = "George";
echo $obj->sayHello();

//! object oriented programming (OOP) is a programming paradigm that uses objects and classes to structure code. In OOP, data and behavior are encapsulated within objects, which can interact with one another through methods. This approach promotes code reusability, modularity, and maintainability.
//! OOPs are mainly based on four principles: encapsulation, inheritance, polymorphism, and abstraction.
