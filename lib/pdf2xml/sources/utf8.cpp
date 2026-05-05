/**********************************************************************
* convertisseur ascii <-> utf8, parce que rien n'est fiable la dedans *
*                                                                     *
* ecrit par Jack3D 24 avril 2007                                      *
***********************************************************************/

#include "utf8.h"

/************************/
string ansi_2_utf8(string ascii)//caracteres sur 8 bits
/************************/
{
	string str;
	unsigned char c,*buf;
	int a=0;
	buf=(unsigned char *)ascii.c_str();
	while(a<ascii.length())
	{
		c=buf[a];
		if (c<128) str+=c;
		if ((c>=128)&&(c<192)) {str+=(char)194;str+=(char)c;}
		if (c>=192) {str+=(char)195;str+=(char)(c-64);}
		a++;
	}
	return str;
}

/************************/
string unicode_2_utf8(string unicode)//caracteres sur 16bits fixe
/************************/
{
	string str;
	unsigned char c,d,*buf;
	int a=0,b;
	buf=(unsigned char *)unicode.c_str();
	while(a<unicode.length())
	{
		c=buf[a];//   abcdefgh
		d=buf[a+1];// ijklmnop
		b=d+(c<<8);
		if (b<128)//0000 -> 007F : 00000000 0jklmnop
		{
			str+=(char)d;// 0jklmnop
		}
		else if (b<2048)// 0080 ->07FF : 00000fgh ijklmnop
		{
			str+=(char)(192|(c<<2)|((d&192)>>6));// 110fghij
			str+=(char)(128|(d&63));// 10klmnop
		}
		else if (b<65535)// 0800 ->FFFF : abcdefgh ijklmnop
		{
			str+=(char)(224|((c&240)>>4));// 1110abcd
			str+=(char)(128|((c&15)<<2)|(d&192)>>6);// 10efghij
			str+=(char)(128|(d&63));// 10klmnop
		}
		a+=2;
	}
	return str;
}

/************************/
string utf8_2_ascii(string utf8)
/************************/
{
	string str;
	unsigned char c,d,*buf;
	int a=0;
	buf=(unsigned char *)utf8.c_str();
	while(a<utf8.length())
	{
		c=buf[a];
		d=(a<(utf8.length()-1))?buf[a+1]:0;
		switch(c)
		{
		case 194:
			if ((d>=128)&&(d<192))
			{
				a++;
				str+=(char)d;
			}
			else
				str+=(char)c;
		break;
		case 195:
			if ((d>=128)&&(d<192))
			{
				a++;
				str+=(char)(d+64);
			}
			else
				str+=(char)c;
		break;
		default: str+=(char)c;
		}
		a++;
	}
	return str;
}
