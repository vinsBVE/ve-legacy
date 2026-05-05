#                                               -*- Autoconf -*-
# Process this file with autoconf to produce a configure script.

AC_PREREQ(2.61)
AC_INIT([serialexec],[1.0.4],[charles.jacquemus@popfactory.fr])

AC_CONFIG_SRCDIR([../sources/circbuffer.cpp])
AM_INIT_AUTOMAKE

AC_CONFIG_HEADER([../sources/config.h])


# Checks for programs.
AC_PROG_CXX
AC_PROG_CC

# Checks for libraries.
AC_CHECK_LIB(pthread, pthread_create, [], [
        echo "Erreur! la library pthread n'est pas presente."
        exit -1
        ])

# Checks for header files.
#AC_HEADER_STDC
AC_CHECK_HEADERS([string.h sys/socket.h arpa/inet.h errno.h stdio.h signal.h])

# Checks for typedefs, structures, and compiler characteristics.
#AC_HEADER_STDBOOL
AC_C_CONST
AC_C_INLINE
AC_HEADER_TIME
AC_STRUCT_TM
AC_C_VOLATILE

# Checks for library functions.
AC_FUNC_SELECT_ARGTYPES
AC_TYPE_SIGNAL
#AC_CHECK_FUNCS([pthread_kill pthread_create])

AC_CONFIG_FILES([makefile])

AC_OUTPUT
