// *********************************************************************************
//
// Copyright 2006, 2007 Jean-Sébastien Gonsette (jsg@quantic-storm.com)
//
// *********************************************************************************
// This file is part of libSock test application.
//
// this code is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
// *********************************************************************************




// ===========================================================================================
// C O N T E X T
// ===========================================================================================

/*--- List of available SOCKpiling contexts ---*/
#define APP_CTX_ANY        0    /* Any context            */
#define APP_CTX_WIN32NT    1    /* Win32/NT MS C++ context*/
#define APP_CTX_LINUX      2    /* Linux C++ context      */


/*--- Win32 - NT ---*/
#if defined(WIN32)
#define APP_CONTEXT   APP_CTX_WIN32NT

/*--- Linux ---*/
#elif defined(__linux__)
#define APP_CONTEXT   APP_CTX_LINUX

/*--- Any other ---*/
#else
#define APP_CONTEXT   APP_CTX_ANY
#endif




// ===========================================================================================
// I N C L U D E S
// ===========================================================================================


// --------- UNIX --------------
#if (APP_CONTEXT == APP_CTX_LINUX)

	#include <stdio.h>
	#include <cstdlib>
	#include <string.h>
	#include <errno.h>
	#include <unistd.h>
	#include <wchar.h>
	#include <pthread.h>

	using namespace std;

// --------- WinNT --------------
#elif (APP_CONTEXT == APP_CTX_WIN32NT)	

	#include <windows.h>
	#include <stdio.h>

#endif
