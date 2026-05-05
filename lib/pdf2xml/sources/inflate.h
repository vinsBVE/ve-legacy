/***************************************
* decompresseur Zlib (inflate)         *
*                                      *
* ecrit par Jack3D 29 mars 2007        *
****************************************/

#ifndef INFLATE_H
#define INFLATE_H

#include "dynbuffer.h"

typedef struct
{
  int bits;
  int huff;
/************************/
}huffcode;
/************************/

typedef struct
{
  int first;
  int len;
  int indx[286];
/************************/
}huffopti;
/************************/

/********fonctions********/
TDynBuffer inflate(unsigned char *bufin);// decompression zlib de l'image

int bitstream2int(unsigned char *bufin,int posi,int len,char reverse);
void length2huffman(int *bits,huffopti *tab,int len);
huffcode readhuff(unsigned char *bufin,int posi,huffopti *tab);

#endif //INFLATE_H
