#include <iostream>
#include <queue>
#include <vector>
#include<string>
using namespace std;
class process {

	string name;
	int arrival_time;
	int burst_time;
	int termination_time;
	int Q;
	int priority;
	int turnaround_time;
	int waiting_time;

public:
	int temp_time;
	int temp_p;
	int temp_at;
	process() {
		int static n = 0;
		n++;
		name = "P" + to_string(n);
		arrival_time = 0;
		burst_time = 0;
		Q = 0;
		priority = 0;
		temp_time = 0;
		turnaround_time = 0;
		waiting_time = 0;
		termination_time = 0;
		temp_p = 0;
		temp_at = 0;
	}
	process(string n, int at, int bt, int q = 0, int p = 0) {
		name = n;
		arrival_time = at;
		burst_time = bt;
		Q = q;
		priority = p;
		temp_time = bt;
		turnaround_time = 0;
		waiting_time = 0;
		termination_time = 0;
		temp_p = priority;
		temp_at = arrival_time;
	}
	void set_values() {
		std::cout << "enter process data" << endl;
		std::cout << "enter name" << endl;
		cin >> name;
		std::cout << "enter arrival time" << endl;
		cin >> arrival_time;
		std::cout << "enter burst time" << endl;
		cin >> burst_time;
		std::cout << "enter Q" << endl;
		cin >> Q;
		std::cout << "enter priority" << endl;
		cin >> priority;
		temp_time = burst_time;
		temp_at = arrival_time;
		temp_p = priority;
	}
	void set_termination_time(int c) {
		termination_time = c;
	}
	void calculate_turnaround_time() {
		turnaround_time = termination_time - arrival_time;
	}

	void calculate_waiting_time() {
		waiting_time = turnaround_time - burst_time;
	}
	string get_name() {
		return name;
	}
	int get_arrival_time() {
		return arrival_time;
	}
	int get_turnaround_time() {
		return turnaround_time;
	}
	int get_waiting_time() {
		return waiting_time;
	}
	int get_burst_time() {
		return burst_time;
	}
	int get_priority() {
		return priority;
	}
	int get_Q() {
		return Q;
	}
	void display() {
		std::cout << "process data" << endl;
		std::cout << "enter name: " <<name<< endl;
	
		std::cout << " arrival time: "<<arrival_time << endl;
	
		std::cout << " burst time: " << burst_time << endl;
		std::cout << "Q: " << Q<< endl;
		std::cout << " Priority: " << priority << endl;
		std::cout << " termination time: " << termination_time << endl;
		std::cout << " turnaround time: " << turnaround_time << endl;
		std::cout << " waiting time: " << waiting_time << endl;
		std::cout << " temp_time : " << temp_time << endl;
		std::cout << " temp-p: " << temp_p<< endl;
		std::cout << "temp at: " << temp_at << endl;
	}
	bool operator<(const process& other) const {
		return temp_time> other.temp_time;
	}
	~process() {
		
	}
};
int menu() {
	
	
	int choice;


	std::cout << "choose type of algorithm" << endl;
	std::cout << "1.FCFS" << endl;
	std::cout << "2.SJF" << endl;
	std::cout << "3.SRTF" << endl;
	std::cout << "4.Priority non_premetive" << endl;
	std::cout << "5.Priority premetive" << endl;
	std::cout << "6.RR" << endl;
	std::cout << "7.exit" << endl;
	std::cout << "enter your choice:" << endl;
	std::cin >> choice;
	return choice;
}
/*priority_queue<process> queue;
for (process x : a) {
	queue.push(x);
}
while (!queue.empty())
{
	cout << queue.top().name << " " << queue.top().time << endl;
	queue.pop();
}*/
void FCFS(process* ptr, int n) {
	process* F = ptr;
	int counter = 0;
	double average_waiting_time = 0;
	double average_turnaround_time = 0;
	
	queue<int> ready_queue;
	int max_time = F[0].get_arrival_time();
	for (int i = 0; i < n; i++)
	{
		if (F[i].get_arrival_time() > max_time) {
			max_time = F[i].get_arrival_time();
	}
	}
	int v = 0;
	while (v <= max_time || !ready_queue.empty()) {

		for (int i = 0; i < n; i++)
		{

			if (v == F[i].temp_at) {


				ready_queue.push(i);
				F[i].temp_at = -1;
			}
		}
			if (!ready_queue.empty())
			{
				int index = ready_queue.front();
				process& p = F[index];
				counter++;
				p.temp_time--;
				if (p.temp_time == 0) {
					p.set_termination_time(counter);
					p.calculate_turnaround_time();
					p.calculate_waiting_time();
					average_turnaround_time += p.get_turnaround_time();
					average_waiting_time += p.get_waiting_time();
					ready_queue.pop();
				}
				v++;
			}
			else {
				counter++;
				v++;
			}


		
		}
	

average_turnaround_time /= n;
average_waiting_time /= n;
std::cout << "average turnaround time= " << average_turnaround_time << endl;
std::cout << "average waiting time= " << average_waiting_time << endl;

}

void SJF(process* ptr, int n) {
	process* F = ptr;
	int counter = 0;
	double average_waiting_time = 0;
	double average_turnaround_time = 0;
	auto cmp = [&F](int a, int b) {

		if (F[a].get_burst_time() != F[b].get_burst_time()) {
			return F[a].get_burst_time() > F[b].get_burst_time();
		}
		if (F[a].get_arrival_time() != F[b].get_arrival_time()) {
			return F[a].get_arrival_time() > F[b].get_arrival_time();
		}

		
		return a > b;

		};

	priority_queue<int, vector<int>, decltype(cmp)> ready_queue(cmp);
	int max_time = F[0].get_arrival_time();
	for (int i = 0; i < n; i++)
	{
		if (F[i].get_arrival_time() > max_time) {
			max_time = F[i].get_arrival_time();

		}
	}
	for (int i = 0; i < n; i++) {
		F[i].temp_time = F[i].get_burst_time();
		F[i].temp_at = F[i].get_arrival_time();
	}
	int v = 0;
	while (v <= max_time || !ready_queue.empty()) {

		for (int i = 0; i < n; i++)
		{

			if (v == F[i].temp_at) {


				ready_queue.push(i);
				F[i].temp_at = -1;
			}
		}
		if (!ready_queue.empty())
		{
			int index = ready_queue.top();
			ready_queue.pop();
			process& p = F[index];
			while (p.temp_time > 0) {
				counter++;
				p.temp_time--;
				v++;

				for (int i = 0; i < n; i++) {
					if (v == F[i].temp_at) {
						ready_queue.push(i);
						F[i].temp_at = -1;
					}
				}
			}
				p.set_termination_time(counter);
				p.calculate_turnaround_time();
				p.calculate_waiting_time();
				average_turnaround_time += p.get_turnaround_time();
				average_waiting_time += p.get_waiting_time();



			
		}
		else {
			counter++;
			v++;
		}



	}


	average_turnaround_time /= n;
	average_waiting_time /= n;
	std::cout << "average turnaround time= " << average_turnaround_time << endl;
	std::cout << "average waiting time= " << average_waiting_time << endl;

}
void SRTF(process* ptr, int n) {
	process* F = ptr;
	int counter = 0;
	double average_waiting_time = 0;
	double average_turnaround_time = 0;
	auto cmp = [&F](int a, int b) {
		if (F[a].temp_time != F[b].temp_time) {
			return F[a].temp_time > F[b].temp_time;
		}
		if (F[a].get_arrival_time() != F[b].get_arrival_time()) {
			return F[a].get_arrival_time() > F[b].get_arrival_time();
		}


		return a > b;
		};

	priority_queue<int, vector<int>, decltype(cmp)> ready_queue(cmp);
	
	int remaining_time = 0;

	
	for (int i = 0; i < n; i++) {
		F[i].temp_time = F[i].get_burst_time();
		F[i].temp_at = F[i].get_arrival_time();
		remaining_time += F[i].temp_time;
	}
	int v = 0;
	while (remaining_time>0) {

		for (int i = 0; i < n; i++)
		{

			if (v == F[i].temp_at) {


				ready_queue.push(i);
				F[i].temp_at = -1;
			}
		}
		if (!ready_queue.empty())
		{
			int index = ready_queue.top();
			ready_queue.pop();
			process& p = F[index];

			counter++;
			p.temp_time--;
			v++;
			remaining_time--;

			if (p.temp_time == 0) {
				p.set_termination_time(counter);
				p.calculate_turnaround_time();
				p.calculate_waiting_time();
				average_turnaround_time += p.get_turnaround_time();
				average_waiting_time += p.get_waiting_time();
			
			}
			else {
				
				ready_queue.push(index);
			}


			
		}


		
		else {
			counter++;
			v++;
		}



	}


	average_turnaround_time /= n;
	average_waiting_time /= n;
	std::cout << "average turnaround time= " << average_turnaround_time << endl;
	std::cout << "average waiting time= " << average_waiting_time << endl;

}

void PNP(process* ptr, int n) {
	process* F = ptr;
	int counter = 0;
	double average_waiting_time = 0;
	double average_turnaround_time = 0;
	auto cmp = [&F](int a, int b) {

		if (F[a].get_priority() != F[b].get_priority()) {
			return F[a].get_priority() > F[b].get_priority();
		}
		if (F[a].get_arrival_time() != F[b].get_arrival_time()) {
			return F[a].get_arrival_time() > F[b].get_arrival_time();
		}


		return a > b;

		};

	priority_queue<int, vector<int>, decltype(cmp)> ready_queue(cmp);
	int max_time = F[0].get_arrival_time();
	for (int i = 0; i < n; i++)
	{
		if (F[i].get_arrival_time() > max_time) {
			max_time = F[i].get_arrival_time();

		}
	}
	for (int i = 0; i < n; i++) {
		F[i].temp_time = F[i].get_burst_time();
		F[i].temp_at = F[i].get_arrival_time();
	}
	int v = 0;
	while (v <= max_time || !ready_queue.empty()) {

		for (int i = 0; i < n; i++)
		{

			if (v == F[i].temp_at) {


				ready_queue.push(i);
				F[i].temp_at = -1;
			}
		}
		if (!ready_queue.empty())
		{
			int index = ready_queue.top();
			ready_queue.pop();
			process& p = F[index];
			while (p.temp_time > 0) {
				counter++;
				p.temp_time--;
				v++;

				for (int i = 0; i < n; i++) {
					if (v == F[i].temp_at) {
						ready_queue.push(i);
						F[i].temp_at = -1;
					}
				}
			}
			p.set_termination_time(counter);
			p.calculate_turnaround_time();
			p.calculate_waiting_time();
			average_turnaround_time += p.get_turnaround_time();
			average_waiting_time += p.get_waiting_time();




		}
		else {
			counter++;
			v++;
		}



	}


	average_turnaround_time /= n;
	average_waiting_time /= n;
	std::cout << "average turnaround time= " << average_turnaround_time << endl;
	std::cout << "average waiting time= " << average_waiting_time << endl;

}

void PP(process* ptr, int n) {
	process* F = ptr;
	int counter = 0;
	double average_waiting_time = 0;
	double average_turnaround_time = 0;
	auto cmp = [&F](int a, int b) {
		if (F[a].get_priority() != F[b].get_priority()) {
			return F[a].get_priority() > F[b].get_priority();
		}
		if (F[a].get_arrival_time() != F[b].get_arrival_time()) {
			return F[a].get_arrival_time() > F[b].get_arrival_time();
		}


		return a > b;
		};

	priority_queue<int, vector<int>, decltype(cmp)> ready_queue(cmp);

	int remaining_time = 0;


	for (int i = 0; i < n; i++) {
		F[i].temp_time = F[i].get_burst_time();
		F[i].temp_at = F[i].get_arrival_time();
		remaining_time += F[i].temp_time;
	}
	int v = 0;
	while (remaining_time > 0) {

		for (int i = 0; i < n; i++)
		{

			if (v == F[i].temp_at) {


				ready_queue.push(i);
				F[i].temp_at = -1;
			}
		}
		if (!ready_queue.empty())
		{
			int index = ready_queue.top();
			ready_queue.pop();
			process& p = F[index];

			counter++;
			p.temp_time--;
			v++;
			remaining_time--;

			if (p.temp_time == 0) {
				p.set_termination_time(counter);
				p.calculate_turnaround_time();
				p.calculate_waiting_time();
				average_turnaround_time += p.get_turnaround_time();
				average_waiting_time += p.get_waiting_time();

			}
			else {

				ready_queue.push(index);
			}



		}



		else {
			counter++;
			v++;
		}



	}


	average_turnaround_time /= n;
	average_waiting_time /= n;
	std::cout << "average turnaround time= " << average_turnaround_time << endl;
	std::cout << "average waiting time= " << average_waiting_time << endl;

}

void RR(process* ptr, int n) {
	process* F = ptr;
	int counter = 0;
	double average_waiting_time = 0;
	double average_turnaround_time = 0;

	queue<int> ready_queue;

	for (int i = 0; i < n; i++) {

		if (F[i].get_Q() <= 0 ||
			F[i].get_burst_time() <= 0 ||
			F[i].get_arrival_time() < 0) {

			cout << "Invalid process data" << endl;
			return;
		}
	}
	int remaining_time = 0;


	for (int i = 0; i < n; i++) {
		F[i].temp_time = F[i].get_burst_time();
		F[i].temp_at = F[i].get_arrival_time();
		remaining_time += F[i].temp_time;
	}
	int v = 0;
	while (remaining_time > 0) {

		for (int i = 0; i < n; i++)
		{

			if (v == F[i].temp_at) {


				ready_queue.push(i);
				F[i].temp_at = -1;
			}
		}
		if (!ready_queue.empty())
		{
			int index = ready_queue.front();
			ready_queue.pop();
			process& p = F[index];

			if (p.temp_time >= p.get_Q()) {
				counter += p.get_Q();
				p.temp_time -= p.get_Q();
				int m = v;
				while (v < (m+ p.get_Q())) {
					for (int i = 0; i < n; i++)
					{
						
						if (v == F[i].temp_at) {


							ready_queue.push(i);
							F[i].temp_at = -1;
						}
					}
					v++;
				}
				remaining_time-=p.get_Q();
			}
			else {
				counter += p.temp_time;
				int l = v;
				while (v < (l+ p.temp_time)) {
					for (int i = 0; i < n; i++)
					{
						
						
							if (v == F[i].temp_at) {
								ready_queue.push(i);
								F[i].temp_at = -1;
							}
						
					}
					v++;
				}

				remaining_time -= p.temp_time;
				p.temp_time -= p.temp_time;
			}
			for (int i = 0; i < n; i++)
			{ // if a process arrived at the end of the quantum ex: p3 when p1 is finishing


				if (v == F[i].temp_at) {
					ready_queue.push(i);
					F[i].temp_at = -1;
				}

			}
			if (p.temp_time == 0) {
				p.set_termination_time(counter);
				p.calculate_turnaround_time();
				p.calculate_waiting_time();
				average_turnaround_time += p.get_turnaround_time();
				average_waiting_time += p.get_waiting_time();

			}
			else {

				ready_queue.push(index);
			}



		}



		else {
			counter++;
			v++;
		}



	}


	average_turnaround_time /= n;
	average_waiting_time /= n;
	std::cout << "average turnaround time= " << average_turnaround_time << endl;
	std::cout << "average waiting time= " << average_waiting_time << endl;


}



int main()
{
	/*auto cmp = [](const task& a, const task& b) {
		return a.time > b.time;
		};*/
	int n;
	std::cout << "enter number of processes" << endl;
	std::cin >> n;
	if (n <= 0)
	{
		std::cout << "Invalid number of processes" << endl;
		return 1;
	}
	process* a = new process[n];
	for (int i = 0; i < n; i++)
	{
		a[i].set_values();
	}

	int x = menu();
	switch (x)
	{
	case 1:
		std::cout << "FCFS" << endl;
		FCFS(a,n);
		break;
	case 2:
		std::cout << "SJF" << endl;
		SJF(a, n);
		break;
	case 3:
		std::cout << "SRTF" << endl;
		SRTF(a, n);
		break;
	case 4:
		std::cout << "priority non_premitive" << endl;
		PNP(a, n);
		break;
	case 5:
		std::cout << "priority premetive" << endl;
		PP(a, n);
		break;
	case 6:
		std::cout << "Round Robin" << endl;
		RR(a, n);
		break;
	case 7:
		std::cout << "exit" << endl;
		break;
	default:
		std::cout << "invalid choice" << endl;
		break;
	}
	delete [] a;
}

