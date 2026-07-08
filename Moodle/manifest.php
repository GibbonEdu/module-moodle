<?php
/*
Gibbon: the flexible, open school platform
Founded by Ross Parker at ICHK Secondary. Built by Ross Parker, Sandra Kuipers and the Gibbon community (https://gibbonedu.org/about/)
Copyright © 2010, Gibbon Foundation
Gibbon™, Gibbon Education Ltd. (Hong Kong)

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 3 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program.  If not, see <http://www.gnu.org/licenses/>.
*/

//This file describes the module, including database tables

//Basic variables
$name = 'Moodle';
$description = 'A module to support support Moodle Integration. This module has no actions and is not seen by users, it just alters the database.';
$entryURL = '';
$type = 'Additional';
$category = '';
$version = '1.2.00';
$author = "Gibbon Foundation";
$url = "https://gibbonedu.org";

//Module tables
$moduleTables[0] = "CREATE VIEW moodleUser AS SELECT LOWER(REPLACE(gibbonPerson.username, ' ', '')) AS username, gibbonPerson.preferredName, gibbonPerson.surname, gibbonPerson.email, gibbonPerson.website FROM gibbonPerson JOIN gibbonRole ON (gibbonRole.gibbonRoleID=gibbonPerson.gibbonRoleIDPrimary) WHERE (gibbonRole.category='Student' OR gibbonRole.category='Staff') AND gibbonPerson.status='Full';";
$moduleTables[1] = "CREATE VIEW moodleCourse AS SELECT gibbonCourse.* FROM gibbonCourse WHERE gibbonCourse.gibbonSchoolYearID=(SELECT gibbonSchoolYear.gibbonSchoolYearID FROM gibbonSchoolYear WHERE gibbonSchoolYear.status='Current');";
$moduleTables[2] = "CREATE VIEW moodleEnrolment AS SELECT DISTINCT gibbonCourse.gibbonCourseID, gibbonCourse.name, LOWER(REPLACE(gibbonPerson.username, ' ', '')) AS username, CASE WHEN gibbonCourseClassPerson.role='Teacher' THEN 'editingteacher' WHEN gibbonCourseClassPerson.role='Student' THEN 'student' ELSE LOWER(REPLACE(gibbonCourseClassPerson.role, ' ', '')) END AS role FROM gibbonCourse JOIN gibbonCourseClass ON (gibbonCourseClass.gibbonCourseID=gibbonCourse.gibbonCourseID) JOIN gibbonCourseClassPerson ON (gibbonCourseClassPerson.gibbonCourseClassID=gibbonCourseClass.gibbonCourseClassID) JOIN gibbonPerson ON (gibbonCourseClassPerson.gibbonPersonID=gibbonPerson.gibbonPersonID) WHERE gibbonPerson.status='Full' AND gibbonCourse.gibbonSchoolYearID=(SELECT gibbonSchoolYear.gibbonSchoolYearID FROM gibbonSchoolYear WHERE gibbonSchoolYear.status='Current');";

//Action rows (none)
;
