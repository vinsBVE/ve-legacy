/***************************************
* decompresseur Lempel-Ziv-Welch (LZW) *
*                                      *
* ecrit par Jack3D 10 décembre 2007    *
****************************************/

#include "LZWDecode.h"


/************************/
TDynBuffer LZWDecode(unsigned char *bufin)
/************************/
{
	TDynBuffer ret;
	int length=9;//on demarre sur 9 bits par code
	int posi=0;
	int code,oldcode=-1;
	int a;
	LZW_element dico[5000];
	int nextelem=0;
	unsigned char buf[2];
	while((code=LZW_bitstream2int(bufin,posi,length))!=257)
	{
		posi+=length;
		if(code==256)
		{
			for(a=0;a<nextelem;a++)
			{
				delete [] dico[a].datas;
				dico[a].len=0;
			}
			length=9;
			nextelem=0;
			oldcode=-1;
		}
		if(code<256)
		{
			buf[0]=(unsigned char)code;
			ret.write(buf,ret.size(),1);
			if ((oldcode>=0)&&(oldcode<256))
			{
				dico[nextelem].len=2;
				dico[nextelem].datas=new unsigned char[2];
				dico[nextelem].datas[0]=(unsigned char)oldcode;
				dico[nextelem].datas[1]=(unsigned char)code;
				nextelem++;
				buf[1]=(unsigned char)code;
			}
			if(oldcode>257)
			{
				dico[nextelem].len=dico[oldcode-258].len+1;
				dico[nextelem].datas=new unsigned char[dico[nextelem].len];
				for(a=0;a<dico[oldcode-258].len;a++)
					dico[nextelem].datas[a]=dico[oldcode-258].datas[a];
				dico[nextelem].datas[dico[oldcode-258].len]=(unsigned char)code;
				buf[1]=(unsigned char)code;
				nextelem++;
			}
			oldcode=code;
		}
		if((code>257)&&((code-258)<nextelem))
		{
			ret.write(dico[code-258].datas,ret.size(),dico[code-258].len);
			if ((oldcode>=0)&&(oldcode<256))
			{
				dico[nextelem].len=2;
				dico[nextelem].datas=new unsigned char[2];
				dico[nextelem].datas[0]=(unsigned char)oldcode;
				dico[nextelem].datas[1]=dico[code-258].datas[0];
				buf[1]=dico[code-258].datas[0];
				nextelem++;
			}
			if(oldcode>257)
			{
				dico[nextelem].len=dico[oldcode-258].len+1;
				dico[nextelem].datas=new unsigned char[dico[nextelem].len];
				for(a=0;a<dico[oldcode-258].len;a++)
					dico[nextelem].datas[a]=dico[oldcode-258].datas[a];
				dico[nextelem].datas[dico[oldcode-258].len]=dico[code-258].datas[0];
				buf[1]=dico[code-258].datas[0];
				nextelem++;
			}
			oldcode=code;
		}
		if((code>257)&&((code-258)>=nextelem))//probleme du LZW, un code inexistant peut apparaitre
		{
			if ((oldcode>=0)&&(oldcode<256))
			{
				buf[0]=(unsigned char)oldcode;
				ret.write(buf,ret.size(),2);
				dico[nextelem].len=2;
				dico[nextelem].datas=new unsigned char[2];
				dico[nextelem].datas[0]=(unsigned char)oldcode;
				dico[nextelem].datas[1]=dico[code-258].datas[0];
				buf[1]=dico[code-258].datas[0];
				nextelem++;
			}
			if(oldcode>257)
			{
				buf[0]=buf[1];
				ret.write(dico[oldcode-258].datas,ret.size(),dico[oldcode-258].len);
				ret.write(buf,ret.size(),1);
				dico[nextelem].len=dico[oldcode-258].len+1;
				dico[nextelem].datas=new unsigned char[dico[nextelem].len];
				for(a=0;a<dico[oldcode-258].len;a++)
					dico[nextelem].datas[a]=dico[oldcode-258].datas[a];
				dico[nextelem].datas[dico[oldcode-258].len]=dico[code-258].datas[0];
				buf[1]=dico[code-258].datas[0];
				nextelem++;
			}
			oldcode=code;
		}
		if (nextelem==(511-258)) length=10;
		if (nextelem==(1023-258)) length=11;
		if (nextelem==(2047-258)) length=12;
	}
	for(a=0;a<nextelem;a++)
		delete [] dico[a].datas;
	return ret;
}

/************************/
int LZW_bitstream2int(unsigned char *bufin,int posi,int len)
/************************/
{
	int a,ret=0;
	for(a=posi;a<posi+len;a++)
	{
		ret<<=1;
		if (bufin[a/8]&(1<<(7-a%8))) ret|=1;
	}
	return ret;
}
