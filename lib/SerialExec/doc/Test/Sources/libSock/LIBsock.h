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
#ifndef LIBSOCK_H
#define LIBSOCK_H



// ===========================================================================================
// C O N T E X T
// ===========================================================================================

//--- List of available contexts ---
#define SOCK_CTX_ANY        0    /* Any context            */
#define SOCK_CTX_WIN32NT    1    /* Win32/NT MS C++ context*/
#define SOCK_CTX_LINUX      2    /* Linux C++ context      */


//--- Win32 - NT ---
#if defined(WIN32)
#define SOCK_CONTEXT   SOCK_CTX_WIN32NT

//--- Linux ---
#elif defined(__linux__)
#define SOCK_CONTEXT   SOCK_CTX_LINUX

//--- Any other ---
#else
#define SOCK_CONTEXT   SOCK_CTX_ANY
#endif



// ===========================================================================================
// I N C L U D E S
// ===========================================================================================

// --------- UNIX --------------
#if (SOCK_CONTEXT==SOCK_CTX_LINUX)

	#include <cstdlib>
	#include <string.h>
	#include <errno.h>

	using namespace std;

// --------- WinNT --------------
#elif (SOCK_CONTEXT == SOCK_CTX_WIN32NT)	

	#define WIN32_LEAN_AND_MEAN		// Exclude rarely-used stuff from Windows headers	
	#define _WIN32_WINNT 0x0400 
	#include <windows.h>

#endif


// ===========================================================================================
// D E F I N I T I O N   E X P O R T
// ===========================================================================================
#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)

	#ifdef LIBSOCK_EXPORTS
		#define LIBSOCK_API __declspec(dllexport)
	#else
		#define LIBSOCK_API __declspec(dllimport)
	#endif

#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
	
	#define LIBSOCK_API				// Empty definition for compatibility purpose
#endif


// ===========================================================================================
// D E F I N I T I O N   E X T E R N
// ===========================================================================================


#ifdef __cplusplus	
#   define SOCK_EXTERN_C    extern "C"
#else
#   define SOCK_EXTERN_C    extern
#endif
#define SOCK_EXTERN  extern 


// ===========================================================================================
// S _ E R R O R
// ===========================================================================================

struct SockError
{
	SockError ()
	{
		errorCode = 0;
		subErrorCode = 0;
		errorStr = NULL;
		subErrorStr [0] = 0;
	}

	unsigned int errorCode;
	unsigned int subErrorCode;
	const char * errorStr;
	char subErrorStr [200];
};

struct SockError_C
{
	unsigned int errorCode;
	unsigned int subErrorCode;
	const char * errorStr;
	char subErrorStr [200];
};



#endif
