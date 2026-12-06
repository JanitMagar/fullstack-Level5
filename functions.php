<?php
function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
  // this part of code can be explained like if the 1 st week is true then it returns the value of 1 week else it is number + "weeks"
}

function getCoursesByLevel($courses, $level) {
  return array_filter( // built in function that keeps items which passes the test
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
  // keeps only the courses that matches the given getCoursesByLevel      
}

function getCourseSummaries($courses) {
  return array_map( // built in function that changes everything
    fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
    $courses
  );
  // changes every courses into texts like "Learn HTML (2 weeks)"
}

function getTotalWeeks($courses) {
  return array_reduce( // built in function that combines all the items into one value
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
  // adds up the number of weeks of all the courses like in mine there is 2 weeks + 3 weeks + 4 weeks = 8 weeks
}
