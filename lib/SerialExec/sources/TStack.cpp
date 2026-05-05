/*******************************************************
 * TStack, singleton de gestion des piles de commandes *
 *                                                     *
 * ecrit par Jack3D le 13 Aout 2007                    *
 *******************************************************/

#include "TStack.h"

TStack *TStack::instance=NULL;

/************************/
int TStack::sortpriority(TStructStack *valmin,TStructStack *valmax)
/************************/
{
	int ret=0;
	if (valmin->priority>valmax->priority) ret=-1;
	if (valmin->priority<valmax->priority) ret=1;
	return ret;
}

/************************/
TStack::TStack()
/************************/
{
	stacks.setsortfunction(sortpriority);
	pthread_mutex_init(&mutex,NULL);
	pthread_mutex_init(&mutexExec,NULL);
	pthread_mutex_init(&mutexError,NULL);
	roundRobin=NULL;
	roundRobinIndex=0;
	roundRobinCount=0;
	errorsLimit=1000000;
}

/************************/
TStack *TStack::getInstance()
/************************/
{
	if(!instance) instance=new TStack();
	return instance;
}

/************************/
void TStack::buildRoundRobin()
/************************/
{
	int a,b,c,d,e,f;
	TStructStack *stack;
	if(roundRobin) delete [] roundRobin;
	roundRobinCount=0;
	roundRobinIndex=0;
	stacks.gotobegin();
	while((stack=stacks.getnext()))
	{
		roundRobinCount+=stack->priority;
	}
	roundRobin=new int[roundRobinCount];
	for(a=0;a<roundRobinCount;a++)
		roundRobin[a]=-1;
	stacks.gotobegin();
	e=0;
	f=0;
	while((stack=stacks.getnext()))// les priorités sont normalement classées du plus petit au plus grand
	{
		for(a=stack->priority-1;a>=0;a--)
		{
			b=(int)(a*(roundRobinCount-f)/(stack->priority*1.0));//arrondi "naturel", ca marche aussi
			c=0;
			d=0;
			while((c!=b)||(roundRobin[d]!=-1))
			{
				if (roundRobin[d]==-1) c++;
				d++;
			}
			roundRobin[d]=e;
		}
		f+=stack->priority;
		e++;
	}
}

/************************/
void TStack::addCommand(int priority,string command)
/************************/
{
	bool find,find2;
	TStructStack *stack;
	string *str,*str2;
	pthread_mutex_lock(&mutex);
	find=false;
	str=new string;
	*str=command;
	stacks.gotobegin();
	while((stack=stacks.getnext())&&(!find))
	{
		if (priority==stack->priority)
		{
			find=true;
			find2=false;
			stack->listCommand.gotobegin();
			while((!find2)&&(str2=stack->listCommand.getnext()))
			{
				if (*str2==command) find2=true;
			}
			if (!find2) stack->listCommand.insert(str,-1,true);
		}
	}
	if(!find)
	{
		stack=new TStructStack;
		stack->priority=priority;
		stack->listCommand.insert(str,-1,true);
		stacks.insert(stack,-1,true);
		stacks.sort(true);
		buildRoundRobin();
	}
	pthread_mutex_unlock(&mutex);
}

/************************/
string TStack::getNextCommand()
/************************/
{
	TStructStack *stack;
	int oldIndex;
	string ret;
	bool find;
	pthread_mutex_lock(&mutex);
	oldIndex=-1;
	find=false;
	if (roundRobinCount>0)
	{
		while((!find)&&(oldIndex!=roundRobinIndex))
		{
			if (oldIndex==-1) oldIndex=roundRobinIndex;
			stack=stacks.get(roundRobin[roundRobinIndex]);
			if (stack->listCommand.size()>0)
			{
				find=true;
				ret=*(stack->listCommand.get(0));
				stack->listCommand.remove(0);
				lastPriority=stack->priority;
			}
			roundRobinIndex++;
			if (roundRobinIndex==roundRobinCount) roundRobinIndex=0;
		}
	}
	pthread_mutex_unlock(&mutex);
	return ret;
}

/************************/
int TStack::getLastPriority()
/************************/
{
	return lastPriority;
}

/************************/
void TStack::addExecCommand(string command)
/************************/
{
	string *str;
	pthread_mutex_lock(&mutexExec);
	str=new string;
	*str=command;
	execCommand.insert(str,-1,true);
	pthread_mutex_unlock(&mutexExec);
}

/************************/
string TStack::getNextExecCommand()
/************************/
{
	string ret;
	pthread_mutex_lock(&mutexExec);
	if (execCommand.size()>0)
	{
		ret=*execCommand.get(0);
		execCommand.remove(0);
	}
	pthread_mutex_unlock(&mutexExec);
	return ret;
}

/************************/
void TStack::addError(string command,string mess,int priority)
/************************/
{
	string *str,strtime;
	time_t rawtime;
	struct tm * timeinfo;
	char printfbuf[1024];
	pthread_mutex_lock(&mutexError);
	time ( &rawtime );
	timeinfo = localtime ( &rawtime );
	strtime=asctime (timeinfo) ;
	while(strtime.c_str()[strtime.length()-1]<32) strtime=strtime.substr(0,strtime.length()-1);//le asctime donne un retour chariot genant a la fin
	str=new string;
	*str=strtime;
	sprintf(printfbuf,"|%d|\0",priority);
	*str+=printfbuf;
	*str+=mess;
	*str+='|';
	*str+=command;
	errors.insert(str,-1,true);
	while(errors.size()>errorsLimit) errors.remove(0);
	pthread_mutex_unlock(&mutexError);
}

/************************/
string TStack::getNextError()
/************************/
{
	string ret;
	pthread_mutex_lock(&mutexError);
	if (errors.size()>0)
	{
		ret=*errors.get(0);
		errors.remove(0);
	}
	pthread_mutex_unlock(&mutexError);
	return ret;
}

/************************/
TStats *TStack::getGeneralStats()
/************************/
{
	TStats *ret;
	TStructStack *stack;
	TStackStats *stackstats;
	pthread_mutex_lock(&mutex);
	ret=new TStats;
	stacks.gotobegin();
	while(stack=stacks.getnext())
	{
		stackstats=new TStackStats;
		stackstats->priority=stack->priority;
		stackstats->countCommands=stack->listCommand.size();
		ret->stackstats.insert(stackstats,-1,true);
	}
	pthread_mutex_unlock(&mutex);
	return ret;
}
