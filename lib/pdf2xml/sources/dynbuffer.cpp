/*******************************************
* gestion de buffer a allocation dynamique *
*                                          *
* ecrit par Jack3D 2 avril 2007            *
********************************************/

#include "dynbuffer.h"

/************************/
TDynBuffer::TDynBuffer(int chunk_size)
/************************/
{
	buffer=new unsigned char[chunk_size];
	bufsize=chunk_size;
	chunk=chunk_size;
	realsize=0;
}

/************************/
TDynBuffer::TDynBuffer(const TDynBuffer &other)
/************************/
{
	bufsize=other.bufsize;
	chunk=other.chunk;
	realsize=other.realsize;
	buffer=new unsigned char[bufsize];
	memcpy(buffer,other.buffer,realsize);
}

/************************/
TDynBuffer & TDynBuffer::operator =(const TDynBuffer &other)
/************************/
{
	if(this != &other)
	{
		chunk=other.chunk;
		realsize=other.realsize;
		bufsize=other.bufsize;
		if (buffer) delete [] buffer;
		buffer=new unsigned char [bufsize];
		memcpy(buffer,other.buffer,bufsize);
	}
	return *this;
}

/************************/
TDynBuffer::~TDynBuffer()
/************************/
{
	if (buffer) delete [] buffer;
}

/************************/
int TDynBuffer::loadfromfile(char *filename)
/************************/
{
  int length,res=0;
	FILE *f;
	f=fopen(filename,"rb");
	if (f)
	{
		res=1;
		fseek(f,0,SEEK_END);
		length = ftell(f);
		bufsize=chunk*(1+length/chunk);
		realsize=length;
		if (buffer) delete [] buffer;
		buffer = new unsigned char [bufsize];
		fseek(f,0,SEEK_SET);
		fread(buffer,1,length,f);
		fclose(f);
	}
	return res;
}

/************************/
int TDynBuffer::savetofile(char *filename)
/************************/
{
  int res=0;
	FILE *f;
	f=fopen(filename,"wb");
	if (f)
	{
		res=1;
		fwrite(buffer,1,realsize,f);
		fclose(f);
	}
	return res;
}

/************************/
void TDynBuffer::write(unsigned char *ptr,int idx,int size)
/************************/
{
	int wannasize;
	int newbufsize;
	unsigned char *buf;
	if ((size>0)&&(idx>=0))
	{
		wannasize=idx+size;
		if (wannasize>bufsize)
		{
			newbufsize=chunk*(1+wannasize/chunk);
			if (chunk*10<newbufsize) chunk*=10;
			buf=new unsigned char[newbufsize];
			memcpy(buf,buffer,realsize);
			memcpy(&(buf[idx]),ptr,size);//copie avant de detruire l'ancien buffer, en cas si le pointeur source est dans cet intervale
			delete [] buffer;
			buffer=buf;
			bufsize=newbufsize;
		}
		else
			memcpy(&(buffer[idx]),ptr,size);
		if (wannasize>realsize) realsize=wannasize;
	}
}

/************************/
int TDynBuffer::size()
/************************/
{
	return realsize;
}

/************************/
unsigned char *TDynBuffer::getptr()
/************************/
{
	return buffer;
}

/************************/
int TDynBuffer::bufcomp(unsigned char *buf,int size,int pos)
/************************/
{
	int a;
	int ret=0;
	if (realsize>=(pos+size))// si y a assez de données dans le buffer
	{
		ret=1;
		for(a=0;(a<size)&&ret;a++)
			if (buffer[a+pos]!=buf[a]) ret=0;
	}
	return ret;
}

/************************/
int TDynBuffer::bufcomp(char *buf,int pos)
/************************/
{
	int a;
	int ret=0;
	ret=1;
	for(a=0;(buf[a])&&ret;a++)
		if (buffer[a+pos]!=buf[a]) ret=0;
	return ret;
}

/************************/
int TDynBuffer::find(unsigned char *buf,int size,int pos)
/************************/
{
	int a,b=0;
	int ret=-1;
	if ((realsize-pos)>=size)// si y a assez de données dans le buffer
	{
		for(a=pos;(a<realsize)&&(b<size);a++)
		{
			if (buffer[a]==buf[b])
				b++;
			else
			{
				b=0;
				if (buffer[a]==buf[b]) b++;
			}
		}
		if (b==size) ret=a-size;
	}
	return ret;
}

/************************/
int TDynBuffer::find(char *buf,int pos)
/************************/
{
	int a,b=0;
	int ret=-1;
	for(a=pos;(a<realsize)&&(buf[b]);a++)
	{
		if (buffer[a]==buf[b])
			b++;
		else
		{
			b=0;
			if (buffer[a]==buf[b]) b++;
		}
	}
	if (!buf[b]) ret=a-b;
	return ret;
}

/************************/
void TDynBuffer::clear()
/************************/
{
	realsize=0;
}
