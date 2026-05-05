/***************************************
* gestion de buffer circulaire + tools *
*                                      *
* ecrit par Jack3D 2 avril 2007        *
****************************************/

#include "circbuffer.h"

/************************/
TCircBuffer::TCircBuffer(int size)
/************************/
{
	buffer=new unsigned char[size];
	ptrin=0;
	ptrout=0;
	bufsize=size;
}

/************************/
TCircBuffer::~TCircBuffer()
/************************/
{
	if (buffer) delete [] buffer;
}

/************************/
void TCircBuffer::addptrin(int offset)
/************************/
{
	ptrin+=offset;
}

/************************/
void TCircBuffer::addptrout(int offset)
/************************/
{
	ptrout+=offset;
	if ((ptrin>=bufsize)&&(ptrout>=bufsize))
	{
		ptrin-=bufsize;
		ptrout-=bufsize;
	}
}

/************************/
int TCircBuffer::dispo()
/************************/
{
	return bufsize-ptrin+ptrout;//buffer dispo
}

/************************/
int TCircBuffer::size()
/************************/
{
	return ptrin-ptrout;//taille des donnees acquises
}

/************************/
int TCircBuffer::write(unsigned char *ptr,int size)
/************************/
{
	int s1,s2,s3;
	s1=dispo();
	s1=(s1>size)?size:s1;// taille a ecrire
	if (s1>0)
	{
		if (ptrin>=bufsize)// |     in--(libre)-->out    |
		{
			memcpy(buffer+ptrin-bufsize,ptr,s1);
		}
		else// |--(libre)-->out     in--(libre)--|
		{
			s2=bufsize-ptrin;
			s2=(s2>s1)?s1:s2;// taille a ecrire in----|
			memcpy(buffer+ptrin,ptr,s2);
			s3=s1-s2;// taille a ecrire |-->   out
			if (s3) memcpy(buffer,ptr+s2,s3);
		}
		addptrin(s1);
	}
	return s1;
}

/************************/
int TCircBuffer::readnoskip(unsigned char *ptr,int size)
/************************/
{
	int s1,s2,s3;
	s1=ptrin-ptrout;// taille donnees acquises
	s1=(s1>size)?size:s1;// taille a lire
	if (s1>0)
	{
		if (ptrin>=bufsize)// |---(data)-->in      out---(data)-->|
		{
			s2=bufsize-ptrout;
			s2=(s1>s2)?s2:s1;// taille a lire out----|
			memcpy(ptr,buffer+ptrout,s2);
			s3=s1-s2;// taille a lire |--->   in
			if (s3) memcpy(ptr+s2,buffer,s3);
		}
		else// |    out---(data)-->in     |
		{
			memcpy(ptr,buffer+ptrout,s1);
		}
	}
	return s1;
}

/************************/
int TCircBuffer::read(unsigned char *ptr,int size)
/************************/
{
	int s;
	s=readnoskip(ptr,size);
	addptrout(s);
	return s;
}

/************************/
int TCircBuffer::skip(int size)
/************************/
{
	int s1;
	s1=ptrin-ptrout;// taille donnees acquises
	s1=(s1>size)?size:s1;// taille a ignorer
	addptrout(s1);
	return s1;
}

/************************/
int TCircBuffer::bufcomp(unsigned char *buf,int size)
/************************/
{
	int a;
	int ret=0;
	int pos=ptrout;
	if ((ptrin-ptrout)>=size)// si y a assez de données dans le buffer
	{
		ret=1;
		for(a=0;(a<size)&&ret;a++)
		{
			if (buffer[pos]!=buf[a]) ret=0;
			pos++;
			if (pos==bufsize) pos=0;
		}
	}
	return ret;
}

/************************/
int TCircBuffer::bufcomp(char *buf)
/************************/
{
	int a,size;
	int ret=0;
	int pos=ptrout;
	size=(ptrin-ptrout);
	ret=1;
	for(a=0;(buf[a])&&ret;a++)
	{
		if (a>=size) ret=0;
		if (buffer[pos]!=(unsigned char)buf[a]) ret=0;
		pos++;
		if (pos==bufsize) pos=0;
	}
	return ret;
}

/************************/
int TCircBuffer::find(unsigned char *buf,int size)
/************************/
{
	int a,b=0,c,d=0;
	int ret=-1;
	int pos=ptrout;
	int bsize=ptrin-ptrout;
	if (bsize>=size)// si y a assez de données dans le buffer
	{
		for(a=0;(a<bsize)&&(ret<0);a++)
		{
			if (buffer[pos]==buf[b])
			{
				b++;
				c=pos;
			}
			else
				b=0;
			if (b==size) ret=c-ptrout+d;
			pos++;
			if (pos==bufsize)
			{
				d=bufsize;
				pos=0;
			}
		}
	}
	return ret;
}

/************************/
int TCircBuffer::find(char *buf)
/************************/
{
	int a,b=0,c=-1;
	int ret=-1;
	int pos=ptrout;
	int bsize=ptrin-ptrout;
	for(a=0;(a<bsize)&&(ret<0);a++)
	{
		if (buffer[pos]==(unsigned char)buf[b])
		{
			b++;
			if (c==-1) c=pos;
		}
		else
		{
			b=0;
			c=-1;
		}
		if (buf[b]==0)
		{
			ret=c-ptrout;
			if (ret<0) ret+=bufsize;
		}
		pos++;
		if (pos==bufsize) pos=0;
	}
	return ret;
}
