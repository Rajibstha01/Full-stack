<?php
	function formatDuration($weeks) {
	    return $weeks === 1 ? "1 week" : $weeks . " weeks";
	}
	function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
	        fn($course) => $course["LevelName"] === $level
	    );
	}
	function getCourseSummaries($courses) {
	    return array_map(
	        fn($course) => $course["Title"] . " (" . formatDuration((int) $course["LengthWeeks"]) . ")",
	        $courses
	    );
	}
	function getTotalWeeks($courses) {
	    return array_reduce(
	        $courses,
	        fn($total, $course) => $total + (int) $course["LengthWeeks"],
	        0
	    );
	}
?>