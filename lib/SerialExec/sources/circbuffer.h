/***************************************
* gestion de buffer circulaire + tools *
*                                      *
* ecrit par Jack3D 2 avril 2007        *
****************************************/

#ifndef CIRCBUFFER_H
#define CIRCBUFFER_H
#include "config.h"

#ifdef HAVE_STRING_H
#include <string.h>//pour le memcpy
#endif

/************************/
class TCircBuffer
/************************/
{
	int bufsize;
	int ptrin;
	int ptrout;
	unsigned char *buffer;
	void addptrin(int offset);
	void addptrout(int offset);
public:
	TCircBuffer(int size=1024);
	~TCircBuffer();
	int write(unsigned char *ptr,int size);
	int readnoskip(unsigned char *ptr,int size);//ne fait pas avancer le pointeur
	int read(unsigned char *ptr,int size);
	int bufcomp(unsigned char *buf,int size);// 1 si ok, 0 sinon, ne fait pas avancer le pointeur
	int bufcomp(char *buf);// version pour les chaines, s'arrete au caractere nul
	int find(unsigned char *buf,int size);// cherche le buffer et retourne sa position par rapport au debut du buffer, retourne -1 si pas trouvé
	int find(char *buf);// version pour les chaines, s'arrete au caractere nul
	int skip(int size);// ignore "size" octets, + rapide que de faire une lecture pour rien
	int dispo();// retourne la taille restante du buffer
	int size();// retourne la taille occupé du buffer
};

#endif //CIRCBUFFER_H
