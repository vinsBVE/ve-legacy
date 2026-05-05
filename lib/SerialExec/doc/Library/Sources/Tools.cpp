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


//=================================================================
//
// I - N - C - L - U - D - E
//
//=================================================================
#include "Tools.h"
#include <stdio.h>


// --------- UNIX --------------
#if (SOCK_CONTEXT== SOCK_CTX_LINUX)

#include <iostream>
	
// --------- WinNT --------------
#elif (SOCK_CONTEXT == SOCK_CTX_WIN32NT)
	
#endif



// ===========================================================================================
//
// F O N C T I O N S   G E N E R A L E S
//
// ===========================================================================================


// ----------------------------------------------------------------------------
// Temps en nombre de tick de ms (utilisé pour calculer des intervalles)
// ----------------------------------------------------------------------------
SOCK_EXTERN_C unsigned int GetTime_tick ()
{
#if (SOCK_CONTEXT == SOCK_CTX_LINUX)

	timespec time;
	unsigned int ms;
	
	clock_gettime (CLOCK_REALTIME, &time);
	ms = time.tv_sec * 1000 + time.tv_nsec / 1000000;
	
	return ms;
	
#elif (SOCK_CONTEXT == SOCK_CTX_WIN32NT)

	return GetTickCount ();
	
#endif
}




// ===========================================================================================
// C _ E V E N T
// ===========================================================================================

// -----------------------------------------------------------------
// CONSTRUCTEUR / DESTRUCTEUR
// -----------------------------------------------------------------

C_Event::C_Event ()
{
#if (SOCK_CONTEXT == SOCK_CTX_LINUX)
	
	pthread_mutex_init (&mutex, NULL);
	pthread_cond_init (&cond, NULL);
	count = 0;
	flag = 0;
	
#elif (SOCK_CONTEXT == SOCK_CTX_WIN32NT)

	w_event = CreateEvent (NULL, true, false, NULL);
	
#endif

	w_manualReset = true;
}

	
C_Event::C_Event (bool manualReset, bool initialState)
{
#if (SOCK_CONTEXT == SOCK_CTX_LINUX)

	pthread_mutex_init (&mutex, NULL);
	pthread_cond_init (&cond, NULL);
	count = 0;
	if (initialState) flag = 1;
	else flag = 0;

#elif (SOCK_CONTEXT == SOCK_CTX_WIN32NT)

	w_event = CreateEvent (NULL, manualReset, initialState, NULL);

#endif

	w_manualReset = manualReset;

}

// -----------------------------------------------------------------
// CONSTRUCTEUR / DESTRUCTEUR
// -----------------------------------------------------------------

C_Event::~C_Event ()
{

#if (SOCK_CONTEXT == SOCK_CTX_LINUX)

	pthread_mutex_destroy (&mutex);
	pthread_cond_destroy (&cond);

#elif (SOCK_CONTEXT == SOCK_CTX_WIN32NT)

	CloseHandle (w_event);

#endif
}


// -----------------------------------------------------------------
// SET
// Signale un evenement
// -----------------------------------------------------------------

bool C_Event::Set ()
{

#if (SOCK_CONTEXT == SOCK_CTX_LINUX)

	bool s = false;

	pthread_mutex_lock (&mutex);

	if (flag == 0)
	{
		s = true;
		flag = 1;
		count ++;
	}

	pthread_mutex_unlock (&mutex);

	if (s == true) pthread_cond_broadcast (&cond);

	return true;

#elif (SOCK_CONTEXT == SOCK_CTX_WIN32NT)

	return SetEvent (w_event) > 0;

#endif

}

// -----------------------------------------------------------------
// RESET
// Reinitialise un evenement
// -----------------------------------------------------------------
bool C_Event::Reset ()
{

#if (SOCK_CONTEXT == SOCK_CTX_LINUX)

	pthread_mutex_lock (&mutex);

	flag = 0;

	pthread_mutex_unlock (&mutex);

	return true;

#elif (SOCK_CONTEXT == SOCK_CTX_WIN32NT)

	return ResetEvent (w_event) > 0;

#endif
}


// -----------------------------------------------------------------
// WAIT
// Attend la signalisation d'un evenement (-1, attente infinie)
// -----------------------------------------------------------------
bool C_Event::Wait (int nbMilli)
{
#if (SOCK_CONTEXT == SOCK_CTX_LINUX)

	timespec timeOut;
	bool r;
	int res;
	unsigned int waitedCount;

	// Programmation de la date limite
	clock_gettime (CLOCK_REALTIME, &timeOut);
	timeOut.tv_sec += (nbMilli / 1000);
	timeOut.tv_nsec += (nbMilli % 1000) * 1000000;


	pthread_mutex_lock (&mutex);

	// Evenement non signale, on passe en sommeil
	if (flag == 0)
	{
		// Etat de count attendu au reveil
		waitedCount = count + 1;

		if (nbMilli < 0)
			res = pthread_cond_wait (&cond, &mutex);
		else
			res = pthread_cond_timedwait (&cond, &mutex, &timeOut);

		// Au moins un evenement s'est produit
		if (count >= waitedCount)
		{
			// Si reset automatique, on met le drapeau a 0 seulement s'il 
			// ne s'est produit qu'un seul evenement
			if (count == waitedCount && w_manualReset == false) flag = 0;
			r = true;
		}
		// L'evenenement n'a pas ete signale dans les temps impartis
		else
			r = false;

	}

	// Evenement signale
	else
	{
		r = true;
	}


	pthread_mutex_unlock (&mutex);

	return r;


#elif (SOCK_CONTEXT == SOCK_CTX_WIN32NT)

	unsigned int r;

	if (nbMilli < 0) nbMilli = INFINITE;
	r = WaitForSingleObject (w_event, nbMilli);

	if (r == WAIT_OBJECT_0) return true;		
	return false;

#endif
}


	

// ===========================================================================================
// C _ M U T E X
// ===========================================================================================


// -----------------------------------------------------------------
// CONSTRUCTEUR
// -----------------------------------------------------------------
C_Mutex::C_Mutex ()
{
#if (SOCK_CONTEXT == SOCK_CTX_LINUX)

	pthread_mutex_init (&w_mutex, NULL);
	pthread_cond_init (&w_cond, NULL);
	

#elif (SOCK_CONTEXT == SOCK_CTX_WIN32NT)

	w_mu = CreateMutex (NULL,false, NULL);
	InitializeCriticalSection (&cs);

#endif


	w_pevent = new C_Event (true, false);	
	w_flagIn = false;
	w_waitLeaving = false;
}


// -----------------------------------------------------------------
// DESTRUCTEUR
// -----------------------------------------------------------------
C_Mutex::~C_Mutex ()
{

#if (SOCK_CONTEXT == SOCK_CTX_LINUX)

	pthread_mutex_destroy (&w_mutex);
	pthread_cond_destroy (&w_cond);



#elif (SOCK_CONTEXT == SOCK_CTX_WIN32NT)

	CloseHandle (w_mu);
	DeleteCriticalSection (&cs);

#endif

	
}


// -----------------------------------------------------------------
// ENTER
// -----------------------------------------------------------------
bool C_Mutex::Enter (int nbMilli)
{

// ====================================================
#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)


	unsigned int r;

	if (nbMilli < 0) nbMilli = INFINITE;
	r = WaitForSingleObject (w_mu, nbMilli);
	
	if (r == WAIT_OBJECT_0) 
	{

		EnterCriticalSection (&cs);
		w_flagIn = true;
		LeaveCriticalSection (&cs);

		return true;		
	}

	return false;


// ====================================================
#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)


	timespec timeEnd, time;
	int res;

	pthread_mutex_lock (&w_mutex);
	
	if (nbMilli >= 0)
	{
		clock_gettime (CLOCK_REALTIME, &timeEnd);
		timeEnd.tv_sec += (nbMilli / 1000);
		timeEnd.tv_nsec += (nbMilli % 1000) * 1000000;
	}

	w_numWait ++;
	
	do
	{

		if (w_flagIn == false)
		{
			w_flagIn = true;
			w_numWait --;
			pthread_mutex_unlock (&w_mutex);

			return true;
		}
		else
		{
			if (nbMilli < 0)
			{
				res = pthread_cond_wait (&w_cond, &w_mutex);
			}
			else
			{
				// Date limite
				clock_gettime (CLOCK_REALTIME, &time);
			            
                if (time.tv_sec > timeEnd.tv_sec || (time.tv_sec == timeEnd.tv_sec && time.tv_nsec > timeEnd.tv_nsec) )
				{
					w_numWait --;
					pthread_mutex_unlock (&w_mutex);
					return false;
				}

				res = pthread_cond_timedwait (&w_cond, &w_mutex, &timeEnd);
			}
		}
	}
	while (true);
	

#endif


}


// -----------------------------------------------------------------
// LEAVE
// -----------------------------------------------------------------
bool C_Mutex::Leave ()
{

// ====================================================
#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)


	bool s2 = false;

	EnterCriticalSection (&cs);
	
	if (ReleaseMutex (w_mu) > 0)
	{
		// Drapeau a zero
		w_flagIn = false;

		
		// Doit lancer le signal
		if (w_waitLeaving == true)
		{
			w_waitLeaving = false;
			s2 = true;
		}
		

		LeaveCriticalSection (&cs);

		// On signale la liberation pour la fonctionEnterWithoutSet
		if (s2 == true) w_pevent->Set ();

		return true;
	}
	

	LeaveCriticalSection (&cs);
	return false;


// ====================================================
#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)


	bool s1 = false, s2 = false;
	bool res;

	pthread_mutex_lock (&w_mutex);

	if (w_flagIn == false) res = false;
	else
	{
		res = true;

		w_flagIn = false;
		if (w_numWait > 0) s1 = true;

		if (w_waitLeaving == true)
		{
			w_waitLeaving = false;
			s2 = true;
		}
	}

	pthread_mutex_unlock (&w_mutex);

	// On lance le signal apres avoir libere le mutex mais la decision se prend avant
	if (s1 == true) pthread_cond_signal (&w_cond);

	// On signale la liberation pour la fonction WaitFree
	if (s2 == true) w_pevent->Set ();

	return res;

#endif

}



// -----------------------------------------------------------------
// WAITFREE
// -----------------------------------------------------------------
bool C_Mutex::WaitFree (int nbMilli)
{

// ====================================================
#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)
	

	if (nbMilli < 0) nbMilli = INFINITE;

	EnterCriticalSection (&cs);

	// Personne ne detient le mutex
	if (w_flagIn == false)
	{
		LeaveCriticalSection (&cs);
		return true;
	}

	w_pevent->Reset ();
	w_waitLeaving = true;
	LeaveCriticalSection (&cs);

	return (w_pevent->Wait (nbMilli));


// ====================================================
#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)

	pthread_mutex_lock (&w_mutex);

	// Personne ne detient le mutex
	if (w_flagIn == false)
	{
		pthread_mutex_unlock (&w_mutex);
		return true;
	}


	w_pevent->Reset ();
	w_waitLeaving = true;
	pthread_mutex_unlock (&w_mutex);

	return (w_pevent->Wait (nbMilli));

#endif
}



// -----------------------------------------------------------------
// TEST
// -----------------------------------------------------------------

bool C_Mutex::Test ()
{


// ====================================================
#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)

	EnterCriticalSection (&cs);

	if (w_flagIn)
	{
		LeaveCriticalSection (&cs);
		return true;
	}
	else
	{
		LeaveCriticalSection (&cs);
		return false;
	}


// ====================================================
#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)

	pthread_mutex_lock (&w_mutex);

	if (w_flagIn)
	{
		pthread_mutex_unlock (&w_mutex);
		return true;
	}
	else
	{
		pthread_mutex_unlock (&w_mutex);
		return false;
	}

#endif

}




// ===========================================================================================
// C _ C S
// ===========================================================================================


// -----------------------------------------------------------------
// CONSTRUCTEUR & DESTRUCTEUR
// -----------------------------------------------------------------


C_CS::C_CS ()
{
#if (SOCK_CONTEXT == SOCK_CTX_LINUX)

	pthread_mutex_init (&w_mutex, NULL);


#elif (SOCK_CONTEXT == SOCK_CTX_WIN32NT)

	InitializeCriticalSection (&w_cs);

#endif
}


C_CS::~C_CS ()
{

#if (SOCK_CONTEXT == SOCK_CTX_LINUX)

	pthread_mutex_destroy (&w_mutex);



#elif (SOCK_CONTEXT == SOCK_CTX_WIN32NT)

	DeleteCriticalSection (&w_cs);

#endif
}


// -----------------------------------------------------------------
// ENTER
// -----------------------------------------------------------------
bool C_CS::EnterCS (/*int nbMilli*/)
{



#if (SOCK_CONTEXT == SOCK_CTX_LINUX)

	if (pthread_mutex_lock (&w_mutex) == 0)
		return true;
	else
		return false;


#elif (SOCK_CONTEXT == SOCK_CTX_WIN32NT)

	EnterCriticalSection (&w_cs);
	return true;


#endif

}



// -----------------------------------------------------------------
// LEAVE
// -----------------------------------------------------------------
bool C_CS::LeaveCS ()
{

#if (SOCK_CONTEXT == SOCK_CTX_LINUX)

	if (pthread_mutex_unlock (&w_mutex) == 0)
		return true;
	else
		return false;


#elif (SOCK_CONTEXT == SOCK_CTX_WIN32NT)

	LeaveCriticalSection (&w_cs);
	return true;

#endif

}
