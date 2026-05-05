/***************************************************************************
                                  phXPNG.h
                             -------------------
                 decompression format Portable Network Graphic

    Autor                : Jack3D
 ***************************************************************************/

/***************************************************************************
 *                                                                         	*
 *   This program is free software; you can redistribute it and/or modify  	*
 *   it under the terms of the GNU General Public License as published by  	*
 *   the Free Software Foundation; either version 2 of the License, or     	*
 *   (at your option) any later version.                                   	*
 *                                                                         	*
 ***************************************************************************/
#ifndef PHXPNG_H
#define PHXPNG_H

#include <stdio.h>

typedef struct
{
  int x;
  int y;
  unsigned char ech;
  unsigned char coul;
  unsigned char compr;
  unsigned char filtre;
  unsigned char entrel;
} png_ihdr;

typedef struct
{
  unsigned char coul[256][3];
  int nbre;
} png_plte;

typedef struct
{
  unsigned int entry[256];
  int nbre;
} png_trns;//transparence Gif-like

typedef struct
{
  png_ihdr ihdr;
  png_plte plte;
  png_trns trns;
  unsigned char *idat;
  unsigned char *bufout;
} png_img;

typedef struct
{
  int bits;
  int huff;
}png_huffcode;

typedef struct
{
  int first;
  int len;
  int indx[286];
}png_huffopti;

png_img *png_extract_bloc(char *name);// lecture du fichier, et decoupage des blocs
void png_inflate(png_img *data);// decompression zlib de l'image
void png_unfiltr(png_img *data);// defiltrage, l'image est encore interlacé et non paletisé
unsigned char *png_palettise(png_img *data); // palettisation et desentrelacage de l'image, il sagit de l'etape finale

/******************* le reste pas touche, fonctionnement interne *******************/

bool png_sign(FILE *f); //signature des png
int png_extract_int(FILE *f);
int png_extract_int(unsigned char *nb);
png_ihdr png_ihdr_interlace(png_ihdr hd,int passe); //calcule la taille x*y de l'image interlacé de la passe "passe"
int png_calclenbufout(png_ihdr hd);//calcule la taille du buffer décompressé, mais non paletisé (bufout zlib) et non interlacé
int png_paeth(int a,int b,int c);
int png_bytetoint(unsigned char oct,int num,int len);
int png_bitstream2int(unsigned char *bufin,int posi,int len,bool reverse);
void png_length2huffman(int *bits,png_huffopti *tab,int len);
png_huffcode png_readhuff(unsigned char *bufin,int posi,png_huffopti *tab);
void strwritetofile(FILE *f,char *str);

/******************** fonctions math de base ( phXMath? ) **************************/

//int power(int a,int b);// a^b
//int min(int a,int b);
//int max(int a,int b);
//int absolu(int a);

#endif //PHXPNG_H
