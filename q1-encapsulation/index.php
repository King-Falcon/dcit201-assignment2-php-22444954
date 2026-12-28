<?php

// Boansi Prince Agyei
// 22444954
// Q1 - Encapsulation

declare(strict_types=1);

require_once "StudentRecord.php";

try {

    $student = new StudentRecord("22333456", "Simora Boakye");

    echo "\nStudent Academic Record\n";

    echo "Student ID: " . $student->studentId . "\n";
    echo "Student Name: " . $student->getName() . "\n\n";

    echo "\nAdding Scores\n";

    var_dump($student->addScore("DCIT 201", 85));
    echo "\n";

    var_dump($student->addScore("MATH 121", 76));
    echo "\n";

    var_dump($student->addScore("DCIT 203", 68));
    echo "\n";

    echo "\nTesting Invalid Score\n";

    var_dump($student->addScore("DCIT 204", 120));
    echo "\n";

    echo "\nTesting Duplicate Course\n";

    var_dump($student->addScore("DCIT 201", 90));
    echo "\n";

    echo "\nTesting Invalid Course Code\n";

    var_dump($student->addScore("dcit201", 70));
    echo "\n";

    echo "\nAcademic Summary\n";

    echo "Total Courses: " . $student->getCourseCount() . "\n";

    echo "Average Score: " . $student->getAverage() . "\n\n";

    echo "\nCourse Grades\n";

    echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";

    echo "MATH 121: " . $student->getGrade("MATH 121") . "\n";

    echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";

    echo "DCIT 205: " . $student->getGrade("DCIT 205") . "\n";

    echo "\nTesting Empty Name\n";

    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }

    echo "\nTesting Private Property\n";

    try {
        echo $student->scores;
    } catch (Error $e) {
        echo "Error: Cannot access private scores property.\n";
    }

    echo "\nTesting Readonly Student ID\n";

    try {
        $student->studentId = "22444954";
    } catch (Error $e) {
        echo "Error: Cannot change readonly student ID.\n";
    }
} catch (InvalidArgumentException $e) {

    echo "Error: " . $e->getMessage();
}
