/**************************************************
* simple BMP 24bits class (a completer si besoin) *
*                                                 *
* ecrit par Jack3D le 16 mai 2007                 *
***************************************************/

#ifndef BMP_H
#define BMP_H

#include <stdio.h>
/************************/
class TBMP
/************************/
{
	unsigned char *buf;
	int largeur;
	int hauteur;
public:
	TBMP();
	~TBMP();
	void setres(int width,int height);// nouvelle resolution = effacage du bmp
	int getheight();
	int getwidth();
	unsigned char *getptr();
	void savetofile(char *filename);
	void setpixel(int x,int y,unsigned int col);// col sur 24 bits RRGGBB le bleu sur l'octet le + faible
	void setpixel(int x,int y,unsigned char R,unsigned char G,unsigned char B);
	unsigned int getpixel(int x,int y);
};

#endif // BMP_H
