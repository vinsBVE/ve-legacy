// *********************************************************************************
//
// Copyright 2006, 2007 Jean-Sébastien Gonsette (jsg@quantic-storm.com)
//
// *********************************************************************************
// This file is part of libSock.
//
// libSock is free library; you can redistribute it and/or modify it.
//
// libSock is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
// *********************************************************************************

//------- Protection for several include --------
#if !defined TOOLS_H
#define TOOLS_H


// ===========================================================================================
// I N C L U D E S
// ===========================================================================================

#include "LIBsock.h"


// ===========================================================================================
// F O N C T I O N S   G E N E R A L E S
// ===========================================================================================

SOCK_EXTERN_C unsigned int GetTime_tick ();


// ===========================================================================================
// C _ E V E N T
// ===========================================================================================

class C_Event
{
public :

	
	C_Event ();
	C_Event (bool manualReset, bool initialState);
	~C_Event ();
	
	bool Set ();
	bool Reset ();
	bool Wait (int nbMilli);
	

private:


#if (SOCK_CONTEXT == SOCK_CTX_LINUX)

	pthread_mutex_t mutex;
	pthread_cond_t cond;
	unsigned int count;
	int flag;

#elif (SOCK_CONTEXT == SOCK_CTX_WIN32NT)
	
	HANDLE w_event;

#endif

	bool w_manualReset;

};


// ===========================================================================================
// C _ M U T E X
// ===========================================================================================

class C_Mutex
{
public:

	C_Mutex ();
	~C_Mutex ();

	bool Enter (int nbMilli);
	bool Leave ();
	bool WaitFree (int nbMilli);
	bool Test ();

private :

#if (SOCK_CONTEXT == SOCK_CTX_LINUX)
	
	pthread_mutex_t w_mutex;
	pthread_cond_t w_cond;
	unsigned int w_numWait;

#elif (SOCK_CONTEXT == SOCK_CTX_WIN32NT)
	
	HANDLE w_mu;	
	CRITICAL_SECTION cs;

#endif

	C_Event *w_pevent;
	bool w_flagIn;
	bool w_waitLeaving;
};



// ===========================================================================================
// C _ C S   (C R T I C I A L   S E C T I O N )
// ===========================================================================================

class C_CS
{
public:

	C_CS ();
	~C_CS ();

//	bool Enter (int nbMilli);
	bool EnterCS ();
	bool LeaveCS ();

private :

#if (SOCK_CONTEXT == SOCK_CTX_LINUX)

	pthread_mutex_t w_mutex;
//	pthread_cond_t w_cond;

//	unsigned int w_numWait;
//	bool w_flagIn;

#elif (SOCK_CONTEXT == SOCK_CTX_WIN32NT)
	
	CRITICAL_SECTION w_cs;
//	HANDLE w_mu;

#endif

	
};


#endif
