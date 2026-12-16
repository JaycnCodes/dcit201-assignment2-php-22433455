<?php
declare(strict_types=1);
//Name: Jason Awuku Afari | Student ID: 22433455 | Question 1

require_once __DIR__ . '/StudentRecord.php';
$r=new StudentRecord("10042363", " Ama Mensah");
echo "Name: {$r->getName()}\n";

echo "Add DCIT 201 (85): "; var_dump($r->addScore("DCIT 201", 85));
echo "Add DCIT 203 (76.5): "; var_dump($r->addScore("DCIT 203", 76.5));
echo "Add CBAS 210 (49): "; var_dump($r->addScore("CBAS 210", 49));

echo "Score 105: "; var_dump($r->addScore("DCIT 211",105));
echo "Duplicate course: "; var_dump($r->addScore("CBAS 210", 80));
echo "Bad code 'dcit201' : "; var_dump($r->addScore("dcit201", 60));

echo "Courses: {$r->getCourseCount()}\n";
echo "Average: {$r->getAverage()}\n";
foreach (["DCIT 201", "DCIT 203", "CBAS 210"] as $c) {
    echo "$c => {$r->getGrade($c)}\n";
}
try {$r->setName("  ");}
catch (InvalidArgumentException $e) {echo "Empty name rejected: {$e->getMessage()}\n";}

try {new StudentRecord("000", " Kofi");}
catch (InvalidArgumentException $e) {echo "Bad ID rejected: {$e->getMessage()}\n";}

try {echo $r->scores; }
catch (Error $e) {echo "Private access blocked:  {$e->getMessage()}\n";}

try { $r->studentId="9999999";}
catch (Error $e) {echo "Readonly blocked:  {$e->getMessage()}\n";}
