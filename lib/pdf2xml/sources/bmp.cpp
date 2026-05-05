/*******************************************
* simple BMP class (a completer si besoin) *
*                                          *
* ecrit par Jack3D le 16 mai 2007          *
********************************************/

#include "bmp.h"

/************************/
TBMP::TBMP()
/************************/
{
	buf=0;
	hauteur=0;
	largeur=0;
}

/************************/
TBMP::~TBMP()
/************************/
{
	if (buf) delete [] buf;
}

/************************/
void TBMP::setres(int width,int height)
/************************/
{
	int a;
	if (buf) delete [] buf;
	if ((width>0)&&(height>0))
	{
		buf=new unsigned char[3*width*height];
		for(a=0;a<3*width*height;a++) buf[a]=0;
		hauteur=height;
		largeur=width;
	}
	else
	{
		buf=0;
		hauteur=0;
		largeur=0;
	}
}

/************************/
int TBMP::getheight()
/************************/
{
	return hauteur;
}

/************************/
int TBMP::getwidth()
/************************/
{
	return largeur;
}

/************************/
unsigned char *TBMP::getptr()
/************************/
{
	return buf;
}

/************************/
void TBMP::savetofile(char *filename)
/************************/
{
	FILE *f;
	unsigned int a;
	unsigned char *reversebuf;
	int b,c,size=3*largeur*hauteur,line=3*largeur;
	if (buf)
	{
		f=fopen(filename,"wb\0");
		if (f)
		{
			reversebuf=new unsigned char [size];
			c=(3*largeur)%4;//Chaque ligne de l'image doit comporter un nombre total d'octets qui soit un multiple de 4
			if (c) c=4-c;
			fwrite("BM",1,2,f);
			a=(3*largeur+c)*hauteur+54;//taille fichier
			fwrite(&a,1,4,f);
			a=0;//champ reservé
			fwrite(&a,1,4,f);
			a=54;//offset debut des donnees (on peut cacher qqchose dans un bmp ??)
			fwrite(&a,1,4,f);
			a=40;//taille de l'entete
			fwrite(&a,1,4,f);
			fwrite(&largeur,1,4,f);
			fwrite(&hauteur,1,4,f);
			a=1;//nbre de plan (tjs a 1, sur 2 octets)
			fwrite(&a,1,2,f);
			a=24;//bits par pixel sur 2 octets
			fwrite(&a,1,2,f);
			a=0;//compression : 0 rien, 1 pour un codage RLE de 8 bits par pixel, 2 RLE 4bits, 3 bitfields (palette ?)
			fwrite(&a,1,4,f);
			a=(3*largeur+c)*hauteur;//taille image
			fwrite(&a,1,4,f);
			a=0;//resolution x pixel par metre (oO)
			fwrite(&a,1,4,f);
			a=0;//resolution y pixel par metre (Oo)
			fwrite(&a,1,4,f);
			a=0;//nbre de couleurs dans la palette
			fwrite(&a,1,4,f);
			a=0;//nbre de couleurs importantes
			fwrite(&a,1,4,f);
			for (b=0;b<size;b+=3)// on swape le R et le B, bmp powa...
			{
				reversebuf[b+2]=buf[b];
				reversebuf[b+1]=buf[b+1];
				reversebuf[b]=buf[b+2];
			}
			a=0;
			for (b=size-line;b>=0;b-=line)//on renverse aussi les lignes pour le bmp
			{
				fwrite(&(reversebuf[b]),1,line,f);
				if (c) fwrite(&a,1,c,f);//Chaque ligne de l'image doit comporter un nombre total d'octets qui soit un multiple de 4
			}
			fclose(f);
			delete [] reversebuf;
		}
	}
}

/************************/
void TBMP::setpixel(int x,int y,unsigned int col)
/************************/
{
	int a=3*(x+y*largeur);
	if ((buf)&&(x>=0)&&(x<largeur)&&(y>=0)&&(y<hauteur))
	{
		buf[a]  =(col&0xFF0000)>>16;
		buf[a+1]=(col&  0xFF00)>>8;
		buf[a+2]=(col&    0xFF);
	}
}

/************************/
void TBMP::setpixel(int x,int y,unsigned char R,unsigned char G,unsigned char B)
/************************/
{
	int a=3*(x+y*largeur);
	if ((buf)&&(x>=0)&&(x<largeur)&&(y>=0)&&(y<hauteur))
	{
		buf[a]  =R;
		buf[a+1]=G;
		buf[a+2]=B;
	}
}

/************************/
unsigned int TBMP::getpixel(int x,int y)
/************************/
{
	int a=3*(x+y*largeur);
	unsigned int col=0;
	if ((buf)&&(x>=0)&&(x<largeur)&&(y>=0)&&(y<hauteur))
	{
		col=buf[a+2]|(buf[a+1]<<8)|(buf[a]<<16);
	}
	return col;
}
