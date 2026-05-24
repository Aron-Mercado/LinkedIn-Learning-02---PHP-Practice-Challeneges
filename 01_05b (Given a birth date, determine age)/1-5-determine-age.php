<?php

class Person {
	private $name;
	private $dob;
	
	function __construct($name, $dob) {
		$this->name = $name;
		$this->dob = $dob;	
	}
	
	public function get_name() {
		return $this->name;
	}
	
	public function get_dob() {
		return $this->dob;
	}
	
	public function get_age() {
		// Challenge: define this function
		// Dev Note: Initial thought process was to just use substring to get the year of each person
		// 			 and use that to subtract from current year to get age. 
		// 		     But appearantly php has built in functions to handle dates and times. 
			$dob = new DateTime($this->dob); // Converts string into date object
			$today = new DateTime(); // Creates object with current date

			$age = date_diff($today, $dob)->y; // ->y = get only the years
			return $age;

	}
}


$joe = new Person('Joe', '1985-10-20');
$erin = new Person('Erin', '1991-08-28');
$teresa = new Person('Teresa', '2017-03-06');
$lou = new Person('Lou', '2020-07-12');

echo $joe->get_name() . ' is '. $joe->get_age() . "\r\n";
echo $erin->get_name() . ' is '. $erin->get_age() . "\r\n";
echo $teresa->get_name() . ' is '. $teresa->get_age() . "\r\n";
echo $lou->get_name() . ' is '. $lou->get_age();
