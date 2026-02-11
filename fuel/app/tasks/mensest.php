<?php

namespace Fuel\Tasks;

class Mensest
{

	/**
	 * This method gets ran when a valid method name is not used in the command.
	 *
	 * Usage (from command line):
	 *
	 * php oil r mensest
	 *
	 * @return string
	 */
	public function run($args = NULL)
	{
		echo "\n===========================================";
		echo "\nRunning DEFAULT task [Mensest demo:Run]";
		echo "\n-------------------------------------------\n\n";
		throw new \Exception("Error Processing Request", 1);
		
	}
}
