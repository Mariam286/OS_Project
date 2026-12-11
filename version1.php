<?php
session_start();

/* ====================================================================
   Ported from os project.cpp  (logic, names, functions, classes, flow kept)
   Only syntax was adapted to PHP.
   ==================================================================== */

class process {

	private $name;
	private $arrival_time;
	private $burst_time;
	private $termination_time;
	private $Q;
	private $priority;
	private $turnaround_time;
	private $waiting_time;
	private static $n = 0;   // C++: int static n = 0; (inside the default constructor)

	public $temp_time;
	public $temp_p;
	public $temp_at;

	// C++ has two constructors: process() and process(string n, int at, int bt, int q = 0, int p = 0)
	// PHP allows only one, so $n === null means "default constructor".
	function __construct($n = null, $at = 0, $bt = 0, $q = 0, $p = 0) {
		if ($n === null) {
			self::$n++;
			$this->name = "P" . self::$n;
			$this->arrival_time = 0;
			$this->burst_time = 0;
			$this->Q = 0;
			$this->priority = 0;
			$this->temp_time = 0;
			$this->turnaround_time = 0;
			$this->waiting_time = 0;
			$this->termination_time = 0;
			$this->temp_p = 0;
			$this->temp_at = 0;
		} else {
			$this->name = $n;
			$this->arrival_time = $at;
			$this->burst_time = $bt;
			$this->Q = $q;
			$this->priority = $p;
			$this->temp_time = $bt;
			$this->turnaround_time = 0;
			$this->waiting_time = 0;
			$this->termination_time = 0;
			$this->temp_p = $this->priority;
			$this->temp_at = $this->arrival_time;
		}
	}
	// C++ read these from cin; on the web page they come from the "Add process" form.
	function set_values($name, $arrival_time, $burst_time, $Q, $priority) {
		$this->name = $name;
		$this->arrival_time = $arrival_time;
		$this->burst_time = $burst_time;
		$this->Q = $Q;
		$this->priority = $priority;
		$this->temp_time = $this->burst_time;
		$this->temp_at = $this->arrival_time;
		$this->temp_p = $this->priority;
	}
	function set_termination_time($c) {
		$this->termination_time = $c;
	}
	function calculate_turnaround_time() {
		$this->turnaround_time = $this->termination_time - $this->arrival_time;
	}

	function calculate_waiting_time() {
		$this->waiting_time = $this->turnaround_time - $this->burst_time;
	}
	function get_name() {
		return $this->name;
	}
	function get_arrival_time() {
		return $this->arrival_time;
	}
	function get_turnaround_time() {
		return $this->turnaround_time;
	}
	function get_waiting_time() {
		return $this->waiting_time;
	}
	function get_burst_time() {
		return $this->burst_time;
	}
	function get_priority() {
		return $this->priority;
	}
	function get_Q() {
		return $this->Q;
	}
	function display() {
		echo "process data<br>";
		echo "enter name: " . $this->name . "<br>";

		echo " arrival time: " . $this->arrival_time . "<br>";

		echo " burst time: " . $this->burst_time . "<br>";
		echo "Q: " . $this->Q . "<br>";
		echo " Priority: " . $this->priority . "<br>";
		echo " termination time: " . $this->termination_time . "<br>";
		echo " turnaround time: " . $this->turnaround_time . "<br>";
		echo " waiting time: " . $this->waiting_time . "<br>";
		echo " temp_time : " . $this->temp_time . "<br>";
		echo " temp-p: " . $this->temp_p . "<br>";
		echo "temp at: " . $this->temp_at . "<br>";
	}
	// C++ operator< (PHP has no operator overloading)
	function operator_less(process $other) {
		return $this->temp_time > $other->temp_time;
	}
	function __destruct() {

	}
}

/* C++ priority_queue<int, vector<int>, decltype(cmp)> -> PHP SplHeap driven by the same cmp lambda.
   cmp(a,b) == true means "a has lower priority than b", exactly like std::priority_queue. */
class ready_priority_queue extends SplHeap {
	private $cmp;
	function __construct($cmp) {
		$this->cmp = $cmp;
	}
	protected function compare($a, $b): int {
		$c = $this->cmp;
		if ($c($a, $b)) return -1;
		if ($c($b, $a)) return 1;
		return 0;
	}
}

/* ---------- helpers added for the web page (not part of the original logic) ---------- */
$gantt = array();   // timeline recorded while the algorithms run
function add_gantt($name, $start, $end) {
	global $gantt;
	$last = count($gantt) - 1;
	if ($last >= 0 && $gantt[$last]['name'] === $name && $gantt[$last]['end'] === $start) {
		$gantt[$last]['end'] = $end;
	} else {
		$gantt[] = array('name' => $name, 'start' => $start, 'end' => $end);
	}
}
function h($s) {
	return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
function fmt_avg($v) {
	return number_format((float)$v, 2, '.', '');
}
function read_int($key, $min, $max) {
	$v = isset($_POST[$key]) ? trim($_POST[$key]) : '';
	return filter_var($v, FILTER_VALIDATE_INT, array('options' => array('min_range' => $min, 'max_range' => $max)));
}

function menu() {
	// C++ printed the list and read the choice; here the choice comes from the select list.
	$choice = isset($_POST['algorithm']) ? (int)$_POST['algorithm'] : 0;
	return $choice;
}

function FCFS($ptr, $n) {
	$F = $ptr;
	$counter = 0;
	$average_waiting_time = 0;
	$average_turnaround_time = 0;

	$ready_queue = array();
	$max_time = $F[0]->get_arrival_time();
	for ($i = 0; $i < $n; $i++)
	{
		if ($F[$i]->get_arrival_time() > $max_time) {
			$max_time = $F[$i]->get_arrival_time();
		}
	}
	$v = 0;
	while ($v <= $max_time || !empty($ready_queue)) {

		for ($i = 0; $i < $n; $i++)
		{

			if ($v == $F[$i]->temp_at) {


				array_push($ready_queue, $i);
				$F[$i]->temp_at = -1;
			}
		}
		if (!empty($ready_queue))
		{
			$index = $ready_queue[0];
			$p = $F[$index];
			add_gantt($p->get_name(), $counter, $counter + 1);
			$counter++;
			$p->temp_time--;
			if ($p->temp_time == 0) {
				$p->set_termination_time($counter);
				$p->calculate_turnaround_time();
				$p->calculate_waiting_time();
				$average_turnaround_time += $p->get_turnaround_time();
				$average_waiting_time += $p->get_waiting_time();
				array_shift($ready_queue);
			}
			$v++;
		}
		else {
			add_gantt(null, $counter, $counter + 1);
			$counter++;
			$v++;
		}



	}


	$average_turnaround_time /= $n;
	$average_waiting_time /= $n;
	echo "<div class='stat'><span class='stat-label'>Average turnaround time</span><span class='stat-value'>" . fmt_avg($average_turnaround_time) . " <small>s</small></span></div>";
	echo "<div class='stat'><span class='stat-label'>Average waiting time</span><span class='stat-value'>" . fmt_avg($average_waiting_time) . " <small>s</small></span></div>";

}

function SJF($ptr, $n) {
	$F = $ptr;
	$counter = 0;
	$average_waiting_time = 0;
	$average_turnaround_time = 0;
	$cmp = function ($a, $b) use ($F) {

		if ($F[$a]->get_burst_time() != $F[$b]->get_burst_time()) {
			return $F[$a]->get_burst_time() > $F[$b]->get_burst_time();
		}
		if ($F[$a]->get_arrival_time() != $F[$b]->get_arrival_time()) {
			return $F[$a]->get_arrival_time() > $F[$b]->get_arrival_time();
		}


		return $a > $b;

	};

	$ready_queue = new ready_priority_queue($cmp);
	$max_time = $F[0]->get_arrival_time();
	for ($i = 0; $i < $n; $i++)
	{
		if ($F[$i]->get_arrival_time() > $max_time) {
			$max_time = $F[$i]->get_arrival_time();

		}
	}
	for ($i = 0; $i < $n; $i++) {
		$F[$i]->temp_time = $F[$i]->get_burst_time();
		$F[$i]->temp_at = $F[$i]->get_arrival_time();
	}
	$v = 0;
	while ($v <= $max_time || !$ready_queue->isEmpty()) {

		for ($i = 0; $i < $n; $i++)
		{

			if ($v == $F[$i]->temp_at) {


				$ready_queue->insert($i);
				$F[$i]->temp_at = -1;
			}
		}
		if (!$ready_queue->isEmpty())
		{
			$index = $ready_queue->top();
			$ready_queue->extract();
			$p = $F[$index];
			while ($p->temp_time > 0) {
				add_gantt($p->get_name(), $counter, $counter + 1);
				$counter++;
				$p->temp_time--;
				$v++;

				for ($i = 0; $i < $n; $i++) {
					if ($v == $F[$i]->temp_at) {
						$ready_queue->insert($i);
						$F[$i]->temp_at = -1;
					}
				}
			}
				$p->set_termination_time($counter);
				$p->calculate_turnaround_time();
				$p->calculate_waiting_time();
				$average_turnaround_time += $p->get_turnaround_time();
				$average_waiting_time += $p->get_waiting_time();




		}
		else {
			add_gantt(null, $counter, $counter + 1);
			$counter++;
			$v++;
		}



	}


	$average_turnaround_time /= $n;
	$average_waiting_time /= $n;
	echo "<div class='stat'><span class='stat-label'>Average turnaround time</span><span class='stat-value'>" . fmt_avg($average_turnaround_time) . " <small>s</small></span></div>";
	echo "<div class='stat'><span class='stat-label'>Average waiting time</span><span class='stat-value'>" . fmt_avg($average_waiting_time) . " <small>s</small></span></div>";

}
function SRTF($ptr, $n) {
	$F = $ptr;
	$counter = 0;
	$average_waiting_time = 0;
	$average_turnaround_time = 0;
	$cmp = function ($a, $b) use ($F) {
		if ($F[$a]->temp_time != $F[$b]->temp_time) {
			return $F[$a]->temp_time > $F[$b]->temp_time;
		}
		if ($F[$a]->get_arrival_time() != $F[$b]->get_arrival_time()) {
			return $F[$a]->get_arrival_time() > $F[$b]->get_arrival_time();
		}


		return $a > $b;
	};

	$ready_queue = new ready_priority_queue($cmp);

	$remaining_time = 0;


	for ($i = 0; $i < $n; $i++) {
		$F[$i]->temp_time = $F[$i]->get_burst_time();
		$F[$i]->temp_at = $F[$i]->get_arrival_time();
		$remaining_time += $F[$i]->temp_time;
	}
	$v = 0;
	while ($remaining_time > 0) {

		for ($i = 0; $i < $n; $i++)
		{

			if ($v == $F[$i]->temp_at) {


				$ready_queue->insert($i);
				$F[$i]->temp_at = -1;
			}
		}
		if (!$ready_queue->isEmpty())
		{
			$index = $ready_queue->top();
			$ready_queue->extract();
			$p = $F[$index];

			add_gantt($p->get_name(), $counter, $counter + 1);
			$counter++;
			$p->temp_time--;
			$v++;
			$remaining_time--;

			if ($p->temp_time == 0) {
				$p->set_termination_time($counter);
				$p->calculate_turnaround_time();
				$p->calculate_waiting_time();
				$average_turnaround_time += $p->get_turnaround_time();
				$average_waiting_time += $p->get_waiting_time();

			}
			else {

				$ready_queue->insert($index);
			}



		}



		else {
			add_gantt(null, $counter, $counter + 1);
			$counter++;
			$v++;
		}



	}


	$average_turnaround_time /= $n;
	$average_waiting_time /= $n;
	echo "<div class='stat'><span class='stat-label'>Average turnaround time</span><span class='stat-value'>" . fmt_avg($average_turnaround_time) . " <small>s</small></span></div>";
	echo "<div class='stat'><span class='stat-label'>Average waiting time</span><span class='stat-value'>" . fmt_avg($average_waiting_time) . " <small>s</small></span></div>";

}

function PNP($ptr, $n) {
	$F = $ptr;
	$counter = 0;
	$average_waiting_time = 0;
	$average_turnaround_time = 0;
	$cmp = function ($a, $b) use ($F) {

		if ($F[$a]->get_priority() != $F[$b]->get_priority()) {
			return $F[$a]->get_priority() > $F[$b]->get_priority();
		}
		if ($F[$a]->get_arrival_time() != $F[$b]->get_arrival_time()) {
			return $F[$a]->get_arrival_time() > $F[$b]->get_arrival_time();
		}


		return $a > $b;

	};

	$ready_queue = new ready_priority_queue($cmp);
	$max_time = $F[0]->get_arrival_time();
	for ($i = 0; $i < $n; $i++)
	{
		if ($F[$i]->get_arrival_time() > $max_time) {
			$max_time = $F[$i]->get_arrival_time();

		}
	}
	for ($i = 0; $i < $n; $i++) {
		$F[$i]->temp_time = $F[$i]->get_burst_time();
		$F[$i]->temp_at = $F[$i]->get_arrival_time();
	}
	$v = 0;
	while ($v <= $max_time || !$ready_queue->isEmpty()) {

		for ($i = 0; $i < $n; $i++)
		{

			if ($v == $F[$i]->temp_at) {


				$ready_queue->insert($i);
				$F[$i]->temp_at = -1;
			}
		}
		if (!$ready_queue->isEmpty())
		{
			$index = $ready_queue->top();
			$ready_queue->extract();
			$p = $F[$index];
			while ($p->temp_time > 0) {
				add_gantt($p->get_name(), $counter, $counter + 1);
				$counter++;
				$p->temp_time--;
				$v++;

				for ($i = 0; $i < $n; $i++) {
					if ($v == $F[$i]->temp_at) {
						$ready_queue->insert($i);
						$F[$i]->temp_at = -1;
					}
				}
			}
			$p->set_termination_time($counter);
			$p->calculate_turnaround_time();
			$p->calculate_waiting_time();
			$average_turnaround_time += $p->get_turnaround_time();
			$average_waiting_time += $p->get_waiting_time();




		}
		else {
			add_gantt(null, $counter, $counter + 1);
			$counter++;
			$v++;
		}



	}


	$average_turnaround_time /= $n;
	$average_waiting_time /= $n;
	echo "<div class='stat'><span class='stat-label'>Average turnaround time</span><span class='stat-value'>" . fmt_avg($average_turnaround_time) . " <small>s</small></span></div>";
	echo "<div class='stat'><span class='stat-label'>Average waiting time</span><span class='stat-value'>" . fmt_avg($average_waiting_time) . " <small>s</small></span></div>";

}

function PP($ptr, $n) {
	$F = $ptr;
	$counter = 0;
	$average_waiting_time = 0;
	$average_turnaround_time = 0;
	$cmp = function ($a, $b) use ($F) {
		if ($F[$a]->get_priority() != $F[$b]->get_priority()) {
			return $F[$a]->get_priority() > $F[$b]->get_priority();
		}
		if ($F[$a]->get_arrival_time() != $F[$b]->get_arrival_time()) {
			return $F[$a]->get_arrival_time() > $F[$b]->get_arrival_time();
		}


		return $a > $b;
	};

	$ready_queue = new ready_priority_queue($cmp);

	$remaining_time = 0;


	for ($i = 0; $i < $n; $i++) {
		$F[$i]->temp_time = $F[$i]->get_burst_time();
		$F[$i]->temp_at = $F[$i]->get_arrival_time();
		$remaining_time += $F[$i]->temp_time;
	}
	$v = 0;
	while ($remaining_time > 0) {

		for ($i = 0; $i < $n; $i++)
		{

			if ($v == $F[$i]->temp_at) {


				$ready_queue->insert($i);
				$F[$i]->temp_at = -1;
			}
		}
		if (!$ready_queue->isEmpty())
		{
			$index = $ready_queue->top();
			$ready_queue->extract();
			$p = $F[$index];

			add_gantt($p->get_name(), $counter, $counter + 1);
			$counter++;
			$p->temp_time--;
			$v++;
			$remaining_time--;

			if ($p->temp_time == 0) {
				$p->set_termination_time($counter);
				$p->calculate_turnaround_time();
				$p->calculate_waiting_time();
				$average_turnaround_time += $p->get_turnaround_time();
				$average_waiting_time += $p->get_waiting_time();

			}
			else {

				$ready_queue->insert($index);
			}



		}



		else {
			add_gantt(null, $counter, $counter + 1);
			$counter++;
			$v++;
		}



	}


	$average_turnaround_time /= $n;
	$average_waiting_time /= $n;
	echo "<div class='stat'><span class='stat-label'>Average turnaround time</span><span class='stat-value'>" . fmt_avg($average_turnaround_time) . " <small>s</small></span></div>";
	echo "<div class='stat'><span class='stat-label'>Average waiting time</span><span class='stat-value'>" . fmt_avg($average_waiting_time) . " <small>s</small></span></div>";

}

function RR($ptr, $n) {
	$F = $ptr;
	$counter = 0;
	$average_waiting_time = 0;
	$average_turnaround_time = 0;

	$ready_queue = array();

	for ($i = 0; $i < $n; $i++) {

		if ($F[$i]->get_Q() <= 0 ||
			$F[$i]->get_burst_time() <= 0 ||
			$F[$i]->get_arrival_time() < 0) {

			echo "<div class='notice error'>Invalid process data: Round Robin needs Q &gt; 0 for every process (set it in the Add process panel).</div>";
			return;
		}
	}
	$remaining_time = 0;


	for ($i = 0; $i < $n; $i++) {
		$F[$i]->temp_time = $F[$i]->get_burst_time();
		$F[$i]->temp_at = $F[$i]->get_arrival_time();
		$remaining_time += $F[$i]->temp_time;
	}
	$v = 0;
	while ($remaining_time > 0) {

		for ($i = 0; $i < $n; $i++)
		{

			if ($v == $F[$i]->temp_at) {


				array_push($ready_queue, $i);
				$F[$i]->temp_at = -1;
			}
		}
		if (!empty($ready_queue))
		{
			$index = $ready_queue[0];
			array_shift($ready_queue);
			$p = $F[$index];

			if ($p->temp_time >= $p->get_Q()) {
				add_gantt($p->get_name(), $counter, $counter + $p->get_Q());
				$counter += $p->get_Q();
				$p->temp_time -= $p->get_Q();
				$m = $v;
				while ($v < ($m + $p->get_Q())) {
					for ($i = 0; $i < $n; $i++)
					{

						if ($v == $F[$i]->temp_at) {


							array_push($ready_queue, $i);
							$F[$i]->temp_at = -1;
						}
					}
					$v++;
				}
				$remaining_time -= $p->get_Q();
			}
			else {
				add_gantt($p->get_name(), $counter, $counter + $p->temp_time);
				$counter += $p->temp_time;
				$l = $v;
				while ($v < ($l + $p->temp_time)) {
					for ($i = 0; $i < $n; $i++)
					{


							if ($v == $F[$i]->temp_at) {
								array_push($ready_queue, $i);
								$F[$i]->temp_at = -1;
							}

					}
					$v++;
				}

				$remaining_time -= $p->temp_time;
				$p->temp_time -= $p->temp_time;
			}
			for ($i = 0; $i < $n; $i++)
			{ // if a process arrived at the end of the quantum ex: p3 when p1 is finishing


				if ($v == $F[$i]->temp_at) {
					array_push($ready_queue, $i);
					$F[$i]->temp_at = -1;
				}

			}
			if ($p->temp_time == 0) {
				$p->set_termination_time($counter);
				$p->calculate_turnaround_time();
				$p->calculate_waiting_time();
				$average_turnaround_time += $p->get_turnaround_time();
				$average_waiting_time += $p->get_waiting_time();

			}
			else {

				array_push($ready_queue, $index);
			}



		}



		else {
			add_gantt(null, $counter, $counter + 1);
			$counter++;
			$v++;
		}



	}


	$average_turnaround_time /= $n;
	$average_waiting_time /= $n;
	echo "<div class='stat'><span class='stat-label'>Average turnaround time</span><span class='stat-value'>" . fmt_avg($average_turnaround_time) . " <small>s</small></span></div>";
	echo "<div class='stat'><span class='stat-label'>Average waiting time</span><span class='stat-value'>" . fmt_avg($average_waiting_time) . " <small>s</small></span></div>";


}

/* ---------- Gantt chart drawing (new, for the web page) ---------- */
function render_gantt($gantt, $colors) {
	if (count($gantt) == 0) return;
	$total = $gantt[count($gantt) - 1]['end'];
	$unit = $total <= 20 ? 52 : ($total <= 50 ? 38 : ($total <= 100 ? 30 : 24));
	echo '<div class="gantt-scroll"><div class="gantt" style="width:' . ($total * $unit) . 'px">';
	echo '<div class="bars">';
	foreach ($gantt as $g) {
		$w = ($g['end'] - $g['start']) * $unit;
		if ($g['name'] === null) {
			echo '<div class="blk idle" style="width:' . $w . 'px" title="Idle ' . $g['start'] . '–' . $g['end'] . ' s"><span>' . ($w >= 44 ? 'Idle' : '') . '</span></div>';
		} else {
			echo '<div class="blk" style="width:' . $w . 'px;background:' . $colors[$g['name']] . '" title="' . h($g['name']) . ' ' . $g['start'] . '–' . $g['end'] . ' s"><span>' . h($g['name']) . '</span></div>';
		}
	}
	echo '</div><div class="ruler">';
	foreach ($gantt as $g) {
		echo '<span style="left:' . ($g['start'] * $unit) . 'px">' . $g['start'] . '</span>';
	}
	echo '<span style="left:' . ($total * $unit) . 'px">' . $total . '</span>';
	echo '</div></div></div>';
	echo '<div class="axis-note">Time in seconds</div>';
}

/* ====================================================================
   main  (C++ main(): read processes -> menu() -> switch -> run)
   ==================================================================== */
$algo_names = array(
	1 => 'FCFS',
	2 => 'SJF',
	3 => 'SRTF',
	4 => 'Priority non-preemptive',
	5 => 'Priority preemptive',
	6 => 'Round Robin'
);

$procs = isset($_SESSION['procs']) ? $_SESSION['procs'] : array();
$selected = isset($_SESSION['algo']) ? (int)$_SESSION['algo'] : 1;
$flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : null;
unset($_SESSION['flash']);
$result = null;
$sim_error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

	if (isset($_POST['add'])) {
		$name = isset($_POST['name']) ? trim($_POST['name']) : '';
		$bt = read_int('burst', 1, 1000);
		$at = read_int('arrival', 0, 1000);
		$pr = read_int('priority', -1000, 1000);
		$q = read_int('q', 0, 1000);
		$err = null;
		if ($name === '' || strlen($name) > 12) {
			$err = 'Enter a process name of 1 to 12 characters.';
		} elseif ($bt === false) {
			$err = 'Burst time must be a whole number from 1 to 1000.';
		} elseif ($at === false) {
			$err = 'Arrival time must be a whole number from 0 to 1000.';
		} elseif ($pr === false) {
			$err = 'Priority must be a whole number.';
		} elseif ($q === false) {
			$err = 'Q must be a whole number from 0 to 1000.';
		} elseif (count($procs) >= 30) {
			$err = 'You can add up to 30 processes.';
		} else {
			foreach ($procs as $pp) {
				if ($pp['name'] === $name) { $err = 'A process named "' . $name . '" already exists. Pick another name.'; }
			}
		}
		if ($err === null) {
			$procs[] = array('name' => $name, 'bt' => $bt, 'at' => $at, 'q' => $q, 'p' => $pr);
			$_SESSION['procs'] = $procs;
			$_SESSION['old'] = array('q' => $q, 'priority' => $pr);
			$_SESSION['flash'] = array('ok', 'Added ' . $name . '.');
		} else {
			$_SESSION['flash'] = array('error', $err);
		}
		header('Location: ' . basename($_SERVER['PHP_SELF']));
		exit;
	}
	elseif (isset($_POST['remove'])) {
		$idx = (int)$_POST['remove'];
		if (isset($procs[$idx])) {
			array_splice($procs, $idx, 1);
			$_SESSION['procs'] = $procs;
		}
		header('Location: ' . basename($_SERVER['PHP_SELF']));
		exit;
	}
	elseif (isset($_POST['clear'])) {
		$_SESSION['procs'] = array();
		header('Location: ' . basename($_SERVER['PHP_SELF']));
		exit;
	}
	elseif (isset($_POST['simulate'])) {
		$_SESSION['algo'] = $selected = menu();
		$n = count($procs);
		if ($n <= 0)
		{
			$sim_error = "Invalid number of processes. Add at least one process first.";
		}
		else {
			$a = array();
			for ($i = 0; $i < $n; $i++)
			{
				$a[$i] = new process();
				$a[$i]->set_values($procs[$i]['name'], $procs[$i]['at'], $procs[$i]['bt'], $procs[$i]['q'], $procs[$i]['p']);
			}

			$x = $selected;
			ob_start();
			switch ($x)
			{
			case 1:
				FCFS($a, $n);
				break;
			case 2:
				SJF($a, $n);
				break;
			case 3:
				SRTF($a, $n);
				break;
			case 4:
				PNP($a, $n);
				break;
			case 5:
				PP($a, $n);
				break;
			case 6:
				RR($a, $n);
				break;
			default:
				echo "<div class='notice error'>invalid choice</div>";
				break;
			}
			$out = ob_get_clean();
			unset($a);
			$result = array('title' => isset($algo_names[$x]) ? $algo_names[$x] : '', 'out' => $out);
		}
	}
}

$colors = array();
foreach ($procs as $i => $pp) {
	$colors[$pp['name']] = 'hsl(' . (((int)round($i * 137.508)) % 360) . ',58%,42%)';
}
$next = count($procs) + 1;
while (true) {
	$taken = false;
	foreach ($procs as $pp) { if ($pp['name'] === 'P' . $next) { $taken = true; } }
	if (!$taken) break;
	$next++;
}
$old = isset($_SESSION['old']) ? $_SESSION['old'] : array('q' => 2, 'priority' => 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>CPU Scheduling Simulator</title>
<style>
	:root {
		--ink: #16233b;
		--ink-soft: #55627a;
		--paper: #eef2f8;
		--card: #ffffff;
		--line: #dde4ef;
		--accent: #0e8f83;
		--accent-dark: #0a6f66;
		--accent-tint: #e3f4f2;
		--danger: #c0392b;
		--danger-tint: #fdecea;
		--radius: 14px;
	}
	* { box-sizing: border-box; }
	body {
		margin: 0;
		font-family: "Segoe UI", system-ui, -apple-system, "Helvetica Neue", Arial, sans-serif;
		color: var(--ink);
		background: var(--paper);
		line-height: 1.5;
	}
	.hero {
		background: linear-gradient(120deg, #14213d 0%, #1c3a5e 60%, #0e6f78 100%);
		color: #fff;
		padding: 34px 24px 70px;
	}
	.wrap { max-width: 1180px; margin: 0 auto; }
	.hero h1 { margin: 0 0 6px; font-size: 1.9rem; letter-spacing: -0.01em; font-weight: 650; }
	.hero p { margin: 0; color: #c9d6ea; max-width: 60ch; }
	main { margin-top: -44px; padding: 0 24px 48px; }
	.layout { display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 22px; align-items: start; }
	.card {
		background: var(--card);
		border: 1px solid var(--line);
		border-radius: var(--radius);
		box-shadow: 0 10px 28px rgba(22, 35, 59, .08);
		padding: 22px;
	}
	.card h2 { margin: 0; font-size: 1.1rem; font-weight: 650; }
	.card-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; gap: 10px; }
	.sub { color: var(--ink-soft); font-size: .88rem; margin: 2px 0 0; }

	table { width: 100%; border-collapse: collapse; }
	th {
		text-align: left; font-weight: 600; font-size: .86rem; color: var(--ink-soft);
		padding: 10px 14px; background: #f5f8fc; border-bottom: 1px solid var(--line);
	}
	th:first-child { border-top-left-radius: 10px; }
	th:last-child { border-top-right-radius: 10px; }
	td { padding: 12px 14px; border-bottom: 1px solid var(--line); font-variant-numeric: tabular-nums; }
	tbody tr:last-child td { border-bottom: 0; }
	.pname { display: flex; align-items: center; gap: 10px; }
	.swatch { width: 12px; height: 12px; border-radius: 4px; flex: none; }
	.pname strong { font-weight: 650; }
	.chip {
		font-size: .72rem; color: var(--ink-soft); background: #eef2f8;
		border-radius: 20px; padding: 1px 8px; white-space: nowrap;
	}
	.x {
		margin-left: auto; border: 0; background: transparent; color: #98a3b8; cursor: pointer;
		font-size: 1.15rem; line-height: 1; border-radius: 8px; padding: 2px 8px;
	}
	.x:hover { color: var(--danger); background: var(--danger-tint); }
	.empty { text-align: center; color: var(--ink-soft); padding: 34px 14px; }

	.controls {
		display: flex; gap: 12px; margin-top: 18px; padding-top: 18px; border-top: 1px dashed var(--line);
	}
	select, input[type=text], input[type=number] {
		width: 100%; font: inherit; color: var(--ink); background: #fff;
		border: 1px solid #c8d2e2; border-radius: 10px; padding: 10px 12px;
	}
	select { flex: 1; }
	select:focus, input:focus, button:focus-visible {
		outline: 3px solid rgba(14, 143, 131, .35); outline-offset: 1px; border-color: var(--accent);
	}
	.btn {
		font: inherit; font-weight: 650; border: 0; border-radius: 10px; cursor: pointer;
		padding: 10px 22px; color: #fff; background: var(--accent); transition: background .15s;
	}
	.btn:hover { background: var(--accent-dark); }
	.btn.ghost { background: transparent; color: var(--ink-soft); font-weight: 500; padding: 6px 12px; border: 1px solid var(--line); }
	.btn.ghost:hover { color: var(--danger); border-color: var(--danger); background: var(--danger-tint); }
	.btn.block { width: 100%; }

	.field { margin-bottom: 14px; }
	.field label { display: block; font-size: .86rem; font-weight: 600; margin-bottom: 5px; }
	.row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
	.hint { font-size: .78rem; color: var(--ink-soft); margin-top: 4px; }

	.notice { border-radius: 10px; padding: 10px 14px; margin-bottom: 16px; font-size: .92rem; }
	.notice.ok { background: var(--accent-tint); color: var(--accent-dark); }
	.notice.error { background: var(--danger-tint); color: var(--danger); }

	.result { margin-top: 22px; }
	.gantt-scroll { overflow-x: auto; padding: 6px 22px 8px; margin: 0 -8px; }
	.gantt { position: relative; }
	.bars { display: flex; height: 64px; border-radius: 10px; overflow: hidden; box-shadow: 0 0 0 1px var(--line); }
	.blk {
		display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 650;
		border-right: 2px solid #fff; overflow: hidden; flex: none;
	}
	.blk:last-child { border-right: 0; }
	.blk span { padding: 0 4px; white-space: nowrap; text-overflow: ellipsis; overflow: hidden; font-size: .92rem; }
	.blk.idle {
		color: var(--ink-soft);
		background: repeating-linear-gradient(135deg, #eef2f8 0 8px, #e1e8f2 8px 16px);
	}
	.ruler { position: relative; height: 30px; margin-top: 6px; border-top: 2px solid var(--ink); }
	.ruler span {
		position: absolute; top: 0; transform: translateX(-50%); font-size: .82rem; font-weight: 600;
		color: var(--ink); padding-top: 6px; font-variant-numeric: tabular-nums;
	}
	.ruler span::before {
		content: ""; position: absolute; left: 50%; top: -2px; width: 2px; height: 6px; background: var(--ink);
		transform: translateX(-50%);
	}
	.axis-note { text-align: right; color: var(--ink-soft); font-size: .8rem; margin: 2px 6px 0; }

	.legend { display: flex; flex-wrap: wrap; gap: 8px 16px; margin: 14px 0 4px; font-size: .86rem; color: var(--ink-soft); }
	.legend i { display: inline-block; width: 11px; height: 11px; border-radius: 4px; margin-right: 6px; vertical-align: -1px; }

	.stats { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 22px; }
	.stat {
		background: linear-gradient(180deg, #f5f8fc, #ecf1f8);
		border: 1px solid var(--line); border-radius: 12px; padding: 16px 20px;
		display: flex; flex-direction: column; gap: 2px;
	}
	.stat-label { color: var(--ink-soft); font-size: .9rem; }
	.stat-value { font-size: 2rem; font-weight: 700; letter-spacing: -0.02em; color: var(--accent-dark); }
	.stat-value small { font-size: .9rem; font-weight: 600; color: var(--ink-soft); }

	@media (max-width: 900px) {
		.layout { grid-template-columns: 1fr; }
		.stats { grid-template-columns: 1fr; }
		.controls { flex-direction: column; }
	}
</style>
</head>
<body>

<header class="hero">
	<div class="wrap">
		<h1>CPU Scheduling Simulator</h1>
		<p>Add your processes, choose an algorithm and see the Gantt chart with the average turnaround and waiting times.</p>
	</div>
</header>

<main>
<div class="wrap">

	<?php if ($flash): ?>
		<div class="notice <?= h($flash[0]) ?>"><?= h($flash[1]) ?></div>
	<?php endif; ?>
	<?php if ($sim_error): ?>
		<div class="notice error"><?= h($sim_error) ?></div>
	<?php endif; ?>

	<div class="layout">

		<!-- Table of processes + algorithm select + simulate button -->
		<section class="card">
			<div class="card-head">
				<div>
					<h2>Processes</h2>
					<p class="sub"><?= count($procs) ?> in the queue</p>
				</div>
				<?php if (count($procs) > 0): ?>
				<form method="post"><button class="btn ghost" type="submit" name="clear" value="1">Clear all</button></form>
				<?php endif; ?>
			</div>

			<form id="removeform" method="post"></form>

			<table>
				<thead>
					<tr><th>Process name</th><th>Burst time</th><th>Arrival time</th></tr>
				</thead>
				<tbody>
				<?php if (count($procs) == 0): ?>
					<tr><td colspan="3" class="empty">No processes yet. Fill in the Add process panel to create the first one.</td></tr>
				<?php else: foreach ($procs as $i => $pp): ?>
					<tr>
						<td>
							<div class="pname">
								<span class="swatch" style="background:<?= $colors[$pp['name']] ?>"></span>
								<strong><?= h($pp['name']) ?></strong>
								<span class="chip">priority <?= (int)$pp['p'] ?></span>
								<span class="chip">Q <?= (int)$pp['q'] ?></span>
								<button class="x" type="submit" form="removeform" name="remove" value="<?= $i ?>" title="Remove <?= h($pp['name']) ?>" aria-label="Remove <?= h($pp['name']) ?>">&times;</button>
							</div>
						</td>
						<td><?= (int)$pp['bt'] ?> s</td>
						<td><?= (int)$pp['at'] ?> s</td>
					</tr>
				<?php endforeach; endif; ?>
				</tbody>
			</table>

			<form method="post" class="controls">
				<select name="algorithm" aria-label="Scheduling algorithm">
					<?php foreach ($algo_names as $k => $label): ?>
						<option value="<?= $k ?>" <?= $selected === $k ? 'selected' : '' ?>><?= h($label) ?></option>
					<?php endforeach; ?>
				</select>
				<button class="btn" type="submit" name="simulate" value="1">Simulate</button>
			</form>
		</section>

		<!-- Add process -->
		<aside class="card">
			<div class="card-head">
				<div>
					<h2>Add process</h2>
					<p class="sub">Enter the details of one process.</p>
				</div>
			</div>
			<form method="post" autocomplete="off">
				<div class="field">
					<label for="name">Process name</label>
					<input id="name" type="text" name="name" maxlength="12" value="P<?= $next ?>" required>
				</div>
				<div class="row2">
					<div class="field">
						<label for="burst">Burst time</label>
						<input id="burst" type="number" name="burst" min="1" max="1000" value="" required>
					</div>
					<div class="field">
						<label for="arrival">Arrival time</label>
						<input id="arrival" type="number" name="arrival" min="0" max="1000" value="0" required>
					</div>
				</div>
				<div class="row2">
					<div class="field">
						<label for="priority">Priority</label>
						<input id="priority" type="number" name="priority" value="<?= (int)$old['priority'] ?>" required>
						<div class="hint">Priority algorithms: lower number runs first.</div>
					</div>
					<div class="field">
						<label for="q">Q</label>
						<input id="q" type="number" name="q" min="0" max="1000" value="<?= (int)$old['q'] ?>" required>
						<div class="hint">Time quantum, used by Round Robin.</div>
					</div>
				</div>
				<button class="btn block" type="submit" name="add" value="1">Add process</button>
			</form>
		</aside>
	</div>

	<?php if ($result !== null): ?>
	<section class="card result">
		<div class="card-head">
			<div>
				<h2>Gantt chart &ndash; <?= h($result['title']) ?></h2>
			</div>
		</div>
		<?php
			if (count($gantt) > 0) {
				render_gantt($gantt, $colors);
				echo '<div class="legend">';
				foreach ($procs as $pp) {
					echo '<span><i style="background:' . $colors[$pp['name']] . '"></i>' . h($pp['name']) . '</span>';
				}
				echo '<span><i style="background:#d5deec"></i>Idle</span></div>';
				echo '<div class="stats">' . $result['out'] . '</div>';
			} else {
				echo $result['out'];
			}
		?>
	</section>
	<?php endif; ?>

</div>
</main>
</body>
</html>