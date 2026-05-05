/*******************************************
* gestion de buffer a allocation dynamique *
*                                          *
* ecrit par Jack3D 2 avril 2007            *
********************************************/

#ifndef DYNBUFFER_H
#define DYNBUFFER_H

#include <string>//pour le memcpy

/************************/
class TDynBuffer
/************************/
{
	int chunk;
	int realsize;
	int bufsize;
	unsigned char *buffer;
public:
	TDynBuffer(int chunk_size=1024);
	TDynBuffer(const TDynBuffer &other);
	TDynBuffer & operator =(const TDynBuffer &buf);
	~TDynBuffer();
	void write(unsigned char *ptr,int idx,int size);
	unsigned char *getptr();
	int size();
	int bufcomp(unsigned char *buf,int size,int pos);
	int find(unsigned char *buf,int size,int pos);
	int bufcomp(char *buf,int pos);
	int find(char *buf,int pos);
	void clear();
	int loadfromfile(char *filename);
	int savetofile(char *filename);
};

#endif //DYNBUFFER_H
