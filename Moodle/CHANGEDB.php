<?php
//USE ;end TO SEPERATE SQL STATEMENTS. DON'T USE ;end IN ANY OTHER PLACES!

$sql = array();
$count = 0;

//v1.0.00 - First version so no code here
$sql[$count][0] = '1.0.00';
$sql[$count][1] = '';

//v1.0.01
++$count;
$sql[$count][0] = '1.0.01';
$sql[$count][1] = '';

//v1.0.02
++$count;
$sql[$count][0] = '1.0.02';
$sql[$count][1] = '';

//v1.0.03
++$count;
$sql[$count][0] = '1.0.03';
$sql[$count][1] = '';

//v1.0.04
++$count;
$sql[$count][0] = '1.0.04';
$sql[$count][1] = '';

//v1.1.00
++$count;
$sql[$count][0] = '1.1.00';
$sql[$count][1] = "
UPDATE gibbonModule SET author='Gibbon Foundation', url='https://gibbonedu.org' WHERE name='Moodle';end
";

//v1.1.01
++$count;
$sql[$count][0] = '1.1.01';
$sql[$count][1] = "";

//v1.1.02
++$count;
$sql[$count][0] = '1.1.02';
$sql[$count][1] = "";

//v1.2.00
++ $count;
$sql[$count][0] = '1.2.00';
$sql[$count][1] = "
CREATE OR REPLACE VIEW moodleUser AS SELECT LOWER(REPLACE(gibbonPerson.username, ' ', '')) AS username, gibbonPerson.preferredName, gibbonPerson.surname, gibbonPerson.email, gibbonPerson.website FROM gibbonPerson JOIN gibbonRole ON (gibbonRole.gibbonRoleID=gibbonPerson.gibbonRoleIDPrimary) WHERE (gibbonRole.category='Student' OR gibbonRole.category='Staff') AND gibbonPerson.status='Full';end
CREATE OR REPLACE VIEW moodleEnrolment AS SELECT DISTINCT gibbonCourse.gibbonCourseID, gibbonCourse.name, LOWER(REPLACE(gibbonPerson.username, ' ', '')) AS username, CASE WHEN gibbonCourseClassPerson.role='Teacher' THEN 'editingteacher' WHEN gibbonCourseClassPerson.role='Student' THEN 'student' ELSE LOWER(REPLACE(gibbonCourseClassPerson.role, ' ', '')) END AS role FROM gibbonCourse JOIN gibbonCourseClass ON (gibbonCourseClass.gibbonCourseID=gibbonCourse.gibbonCourseID) JOIN gibbonCourseClassPerson ON (gibbonCourseClassPerson.gibbonCourseClassID=gibbonCourseClass.gibbonCourseClassID) JOIN gibbonPerson ON (gibbonCourseClassPerson.gibbonPersonID=gibbonPerson.gibbonPersonID) WHERE gibbonPerson.status='Full' AND gibbonCourse.gibbonSchoolYearID=(SELECT gibbonSchoolYear.gibbonSchoolYearID FROM gibbonSchoolYear WHERE gibbonSchoolYear.status='Current');end
";
