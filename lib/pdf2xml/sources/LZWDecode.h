/********************************************************
* decompresseur Lempel-Ziv-Welch (LZW)                  *
* http://marknelson.us/1989/10/01/lzw-data-compression/ *
*                                                       *
* ecrit par Jack3D 10 décembre 2007                     *
*********************************************************/

#ifndef LZWDECODE_H
#define LZWDECODE_H

#include "dynbuffer.h"

typedef struct
{
  int len;
  unsigned char *datas;
/************************/
}LZW_element;
/************************/

/********fonctions********/
TDynBuffer LZWDecode(unsigned char *bufin);// decompression LZW

int LZW_bitstream2int(unsigned char *bufin,int posi,int len);

#endif //LZWDECODE_H
