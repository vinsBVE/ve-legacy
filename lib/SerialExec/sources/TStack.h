/*******************************************************
 * TStack, singleton de gestion des piles de commandes *
 *                                                     *
 * ecrit par Jack3D le 13 Aout 2007                    *
 *******************************************************/

#ifndef TSTACK_H_
#define TSTACK_H_
#include "config.h"

#include "linkedlist.h"
#ifdef HAVE_STRING_H
#include <string>
#endif
using namespace std;

typedef struct
{
	int priority;
	int countCommands;
/************************/
}TStackStats;
/************************/

typedef struct
{
	TList<TStackStats> stackstats;
	//TList<TStackStats> errorstats;
/************************/
}TStats;
/************************/

class TStack
{
private:

	typedef struct
	{
		int priority;
		TList<string> listCommand;
	/************************/
	}TStructStack;
	/************************/

	static TStack *instance;
	TList<TStructStack> stacks;
	TList<string> execCommand;//pile pour l'executeur
	TList<string> errors;
	int errorsLimit;
	int lastPriority;
	pthread_mutex_t mutex;
	pthread_mutex_t mutexExec;
	pthread_mutex_t mutexError;
	int *roundRobin;
	int roundRobinIndex;
	int roundRobinCount;
	
	TStack();
	static int sortpriority(TStructStack *valmin,TStructStack *valmax);
	void buildRoundRobin();
	
public:

	static TStack *getInstance();
	void addCommand(int priority,string command);
	string getNextCommand();
	int getLastPriority();
	TStats *getGeneralStats();
	void addExecCommand(string command);
	string getNextExecCommand();
	void addError(string command,string mess,int priority);
	string getNextError();
};


#endif /*TSTACK_H_*/
