//------- Protection for several include --------
#ifndef LIBIRIS_H
#define LIBIRIS_H



// ===========================================================================================
// C O N T E X T
// ===========================================================================================


//--- List of available compiling contexts ---*/
#define IRIS_CTX_ANY        0    /* Any context            */
#define IRIS_CTX_WIN32NT   11    /* Win32/NT MS C++ context*/
#define IRIS_CTX_LINUX     12    /* Linux C++ context      */

//--- Win32 - NT ---
#if defined(WIN32)
	#define IRIS_CONTEXT   IRIS_CTX_WIN32NT

//--- Linux ---
#elif defined(__linux__)
	#define IRIS_CONTEXT   IRIS_CTX_LINUX

///--- Any other ---
#else
	#define IRIS_CONTEXT   IRIS_CTX_ANY

#endif

// ===========================================================================================
// I N C L U D E S
// ===========================================================================================


// --------- UNIX --------------
#if (IRIS_CONTEXT==IRIS_CTX_LINUX )

	#include <cstdlib>
	#include <string.h>
	#include <errno.h>

	using namespace std;
	

// --------- WinNT --------------
#elif (IRIS_CONTEXT == IRIS_CTX_WIN32NT)	

	#define WIN32_LEAN_AND_MEAN		// Exclude rarely-used stuff from Windows headers	
	#define _WIN32_WINNT 0x0400 
	#include <windows.h>

#else

#endif



// ===========================================================================================
// D E F I N E S
// ===========================================================================================



// ===========================================================================================
// I N C L U S I O N   D E S   L I B R A I R E S
// ===========================================================================================

#if (IRIS_CONTEXT == IRIS_CTX_LINUX)

#elif (IRIS_CONTEXT == IRIS_CTX_WIN32NT)	

#endif



// ===========================================================================================
// D E F I N I T I O N   E X P O R T
// ===========================================================================================
#if (IRIS_CONTEXT == IRIS_CTX_WIN32NT)

	#ifdef LIBIRIS_EXPORTS
		#define LIBIRIS_API __declspec(dllexport)
	#else
		#define LIBIRIS_API __declspec(dllimport)
	#endif

#elif (IRIS_CONTEXT == IRIS_CTX_LINUX)
	
	#define LIBIRIS_API				// Empty definition for compatibility purpose
#endif


// ===========================================================================================
// D E F I N I T I O N   E X T E R N
// ===========================================================================================


#ifdef __cplusplus	
#   define IRIS_EXTERN_C    extern "C"
#else
#   define IRIS_EXTERN_C    extern
#endif
#define IRIS_EXTERN  extern 


// ===========================================================================================
// S _ E R R O R
// ===========================================================================================

struct S_Error
{
	S_Error ()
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

struct S_Error_C
{
	unsigned int errorCode;
	unsigned int subErrorCode;
	const char * errorStr;
	char subErrorStr [200];
};



#endif

