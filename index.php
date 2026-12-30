<?php
// All revision PHP 8.0 features are included in this file
//-if u used return type u must use print and echo in the function body 
declare(strict_types=1);
const TAX_RATE = 0.10;
$companyName = "My Company";
$student_score = 60;

function displayName():void{
    global $companyName;
    echo $companyName;
};

displayName();
function calculateBonus(int|float $num,int|float $bonus):void{
    global $totalBonus, $_bonus;
    $_bonus = $bonus;
    $totalBonus = $num + $bonus;
    
}
echo "<br>";
function display(){
    global $totalBonus, $_bonus;
    echo "Bonus: " . $_bonus . "<br>";
    echo "Total Bonus: " . $totalBonus;
    }
    calculateBonus(100, 25);
    display();
echo "<br>";
    
/*
    function calculateBonus(float $num): float {
        $bonus = $num * 0.25;
        $totalBonus = $num + $bonus;
        
        return $totalBonus;
        }
        
        function display(float $totalBonus): void {
            echo $totalBonus;
            }
            
            $result = calculateBonus(1000);
            
            display($result);
            //////////////////////
            echo "<br>";
            if ($student_score >= 60) 
            echo 'Pass';
            elseif ($student_score >= 50) 
            echo 'Fail';
            elseif ($student_score >= 40) 
            echo 'Fail';
            */
            
            $result = match (true) {
                $student_score >= 60 => 'Pass',
                $student_score >= 50 => 'Fail',
                $student_score >= 40 => 'Fail',
                default => 'Invalid Score'
                };
                
                echo $result;
                echo "<br>";
                
$en_day_name = 'ja';

$ar_day_name = match ($en_day_name) {
    'sat' => 'السبت',
    'sun' => 'الأحد',
    'mon' => 'الإثنين',
    'tue' => 'الثلاثاء',
    'wed' => 'الأربعاء',
    'thu' => 'الخميس',
    'fri' => 'الجمعة',
    default => 'no found'
};
echo $ar_day_name;

echo "<br>";
function checkAge(int|float $age){
    match (true) {
        $age >= 18 => print("You are an adult"),
        $age >= 13 && $age < 18 => print("You are a teenager"),
        $age >= 0 && $age < 13 => print("You are a child"),
        default => print("Invalid age")
        };
}
checkAge(20);
echo "<br>";

function calculateGrade(int|float $score): string {
    return match (true) {
        $score >= 90 => 'A',
        $score >= 80 => 'B',
        $score >= 70 => 'C',
        $score >= 60 => 'D',
        default => 'F'
    };
}

function final_grade(int|float $sCore): string {
    return match (true) {
        $sCore < 0 || $sCore > 100 => 'Invalid',
        $sCore >= 90 => 'Excellent',
        $sCore >= 80 => 'Very Good',
        $sCore >= 70 => 'Good',
        $sCore >= 50 => 'Satisfactory',
        default => 'Fail'
    };
}
echo calculateGrade(85);
echo "<br>";
echo final_grade(70);
echo "<br>";

//even and odd
function number(int|float $n): string {
    return match (true) {
        $n % 2 === 0 => 'Even',
        $n % 2 !== 0 => 'Odd',
        default => 'Invalid'
    };
}
echo number(5);
echo "<br>";
//login
function checkLogin(string $username, string $password): string {
    return match (true) {
        $username === 'admin' && $password === '1234' => 'Login successful',
        $username === 'admin' && $password !== '1234' => 'Incorrect password',
        $username !== 'admin' => 'User not found',
        default => 'Invalid credentials'
    };
}
echo checkLogin('admin', '1234');
echo "<br>";
//summary match type 
$msg = match ($day) {
    'sun', 'mon', 'tue', 'wed', 'thu' => 'Enjoy your work',
    'sat', 'fri' => 'Happy Weekend',
    default => 'Invalid day name'
};
echo $msg;
echo "<br>";
// switch
function trafficLight(string $color): string {
    switch ($color) {
        case 'red':
            return 'Stop';
            case 'yellow':
                return 'Caution';
                case 'green':
                    return 'Go';
                    default:
                    return 'Invalid color';
                    }
                    }
echo trafficLight('red');
                    
echo "<br>";

//arrow function
$traffic=fn(string $color): string => match ($color) {
    'red' => 'Stop',
    'yellow' => 'Caution',
    'green' => 'Go',
    default => 'Invalid color'
};
echo $traffic('green');

echo "<br>";
// Rest operator (...), variadic parameters
function sum(...$numbers) {
    return array_sum($numbers);
}
$values = [10, 20, 30];

echo sum(...$values); // is better
echo "<br>";
echo sum(5, 15, 25, 35);
echo "<br>";

//default parameter value if i don't pass meaning typed number, the second parameter it will take the default value 0
$total=fn(float $price, float $discount = 0): float => $price - $discount;
echo $total(1000, 100);
echo "<br>";
echo $total(1000);
echo "<br>";
//--loops (for, while, do while, foreach)//

//this array i will usr it for gallery and i will use it in the for loop to print all the names in the array
$onsite = [ 'Marleen', 'Youssef' , 'Nour' , 'Michael' , 'Ahmed' ];
for ($i = 0 ; $i < count($onsite) ; $i++) {
    print_r($onsite[$i]);
    echo "<br>";
}

$i = 1;
//-- while loop
/*while ($i <= 30) {
    if ($i % 2 === 0) {
        echo $i . "<br>";
    }

    $i++;
}*/
//-- do while loop
do {
    if ($i % 2 === 0) {
        echo $i . "<br>";
    }
    $i++;
} while ($i <= 10);

//looking 
//--for (initialization; condition; increment)
//--$total += $numbers[$i];  ==  $total += $numbers[$i]; 


//-- bool type is used to indicate that a function will return a boolean value (true or false). It helps with type safety and clarity in the code.
function createUser(string $name, string $role = "user", bool $active = true): void
{
    echo "Name: $name <br>";
    echo "Role: $role <br>";
    echo "Active: " . ($active ? "Yes" : "No");
    //->Ternary Operator : echo "Active: " . ($active ? "Yes" : "No");
}
createUser(name: "Youssef", active: false);

echo "<br>";
/////////
$secondArray = [5,6,9,2,7,0];
array_pop($secondArray);
print_r($secondArray);