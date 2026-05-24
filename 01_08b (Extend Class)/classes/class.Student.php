<?php 
	require_once( 'class.Person.php' );
	
	class Student extends Person {
		private $gpa;
		private $graduation_year;
		
		function __construct($name, $dob, $graduation_year = null, $gpa = 0.00) {

			// Call parent constructor (Person)
			// Without this, name and dob won’t be initialized
			parent::__construct($name, $dob);

			// Set default graduation year if not provided
			if ($graduation_year === null) {
				$currentYear = date("Y");
				$this->graduation_year = $currentYear + 4;
			} else {
				$this->graduation_year = $graduation_year;
			}

			// Set GPA
			$this->gpa = $gpa;

		}
		
		public function get_graduation_year() {
			return $this->graduation_year;
		}
		
		public function get_gpa() {
			return $this->gpa;
		}
		
		public function set_gpa( $gpa ) {
			$this->gpa = $gpa;
		}
	}
