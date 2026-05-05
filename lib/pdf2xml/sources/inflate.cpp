/***************************************
* decompresseur Zlib (inflate)         *
*                                      *
* ecrit par Jack3D 29 mars 2007        *
****************************************/

#include "inflate.h"

/************************/
TDynBuffer inflate(unsigned char *bufin)
/************************/
{
	TDynBuffer dynbufout;
	huffcode reponse;
	int dynalithuff[286],dynadisthuff[30],tabhclen[19];
	huffopti fixedhuff_r[33],dynalithuff_r[33],dynadisthuff_r[33],tabhclen_r[33];
	int codelength[29][2],codedist[30][2];
	int ordrhclen[]={16,17,18,0,8,7,9,6,10,5,11,4,12,3,13,2,14,1,15};
	int a,b,c,d,bitcounter=0,outcounter=0,storage,hlit,hdist,hclen;
	char final;
	unsigned char v;
	fixedhuff_r[7].first=0;// 7 bits huffman 0->23					RFC 1951 BTYPE=01
	fixedhuff_r[7].len=24;
	for(a=0;a<24;a++)
		fixedhuff_r[7].indx[a]=a+256; // 256 -> 279
	fixedhuff_r[8].first=48;// 8 bits huffman 48 -> 197
	fixedhuff_r[8].len=150;
	for(a=0;a<144;a++)
		fixedhuff_r[8].indx[a]=a; // 0 -> 143
	for(a=0;a<6;a++)
		fixedhuff_r[8].indx[a+144]=a+280; // 280 -> 285
	fixedhuff_r[9].first=400;// 9 bits huffman 400->511
	fixedhuff_r[9].len=112;
	for(a=0;a<112;a++)
		fixedhuff_r[9].indx[a]=a+144;// 144 -> 255
	for(a=0;a<8;a++)
		codelength[a][1]=0;//extra bits
	for(a=8;a<12;a++)
		codelength[a][1]=1;
	for(a=12;a<16;a++)
		codelength[a][1]=2;
	for(a=16;a<20;a++)
		codelength[a][1]=3;
	for(a=20;a<24;a++)
		codelength[a][1]=4;
	for(a=24;a<28;a++)
		codelength[a][1]=5;
	codelength[28][1]=0;
	codelength[0][0]=3;//length 3->258
	for(a=1;a<29;a++)
		codelength[a][0]=codelength[a-1][0]+(1<<(2,codelength[a-1][1]));
	codelength[28][0]=258;// c pas 259, voir RFC
	codedist[0][1]=0;
	codedist[1][1]=0;
	codedist[2][1]=0;
	codedist[3][1]=0;
	codedist[4][1]=1;
	codedist[5][1]=1;
	codedist[6][1]=2;
	codedist[7][1]=2;
	codedist[8][1]=3;
	codedist[9][1]=3;
	codedist[10][1]=4;
	codedist[11][1]=4;
	codedist[12][1]=5;
	codedist[13][1]=5;
	codedist[14][1]=6;
	codedist[15][1]=6;
	codedist[16][1]=7;
	codedist[17][1]=7;
	codedist[18][1]=8;
	codedist[19][1]=8;
	codedist[20][1]=9;
	codedist[21][1]=9;
	codedist[22][1]=10;
	codedist[23][1]=10;
	codedist[24][1]=11;
	codedist[25][1]=11;
	codedist[26][1]=12;
	codedist[27][1]=12;
	codedist[28][1]=13;
	codedist[29][1]=13;//extra bits
	codedist[0][0]=1;//distance 1->32768
	for(a=1;a<30;a++)
		codedist[a][0]=codedist[a-1][0]+(1<<(2,codedist[a-1][1]));// les tables statiques sont pretes !
	bitcounter=16;// on saute les 2 premiers caracteres propre a zlib
	do
	{
		final=(bitstream2int(bufin,bitcounter,1,0)==1);
		bitcounter++;
		storage=bitstream2int(bufin,bitcounter,2,0);
		bitcounter+=2;
		switch (storage)
		{
			case 0: // pas de compression
				if (bitcounter%8==0) bitcounter-=8;//si on commence un octet, alors cet octet compte (ne pas le suater)
				b=bufin[(bitcounter/8)+1]+bufin[(bitcounter/8)+2]*256;
				dynbufout.write(&(bufin[(bitcounter/8)+5]),outcounter,b);
/*				for(a=0;a<b;a++)
					bufout[outcounter+a]=bufin[(bitcounter/8)+5+a];*/
				outcounter+=b;
				bitcounter=(5+b+(bitcounter/8))*8;
			break;
			case 1: // compression sur table fixe
				do
				{
					reponse=readhuff(bufin,bitcounter,fixedhuff_r);
					bitcounter+=reponse.bits;
					if (reponse.huff<256)
					{
//						bufout[outcounter]=reponse.huff;
						v=reponse.huff;
						dynbufout.write(&v,outcounter,1);
						outcounter++;
					}
					if (reponse.huff>256)
					{
						a=codelength[reponse.huff-257][0]+bitstream2int(bufin,bitcounter,codelength[reponse.huff-257][1],0);
						bitcounter+=codelength[reponse.huff-257][1];
						c=bitstream2int(bufin,bitcounter,5,1);
						bitcounter+=5;
						d=codedist[c][0]+bitstream2int(bufin,bitcounter,codedist[c][1],0);
						bitcounter+=codedist[c][1];
						if (a>d)
						{
							for(c=0;c<a;c+=d)
								dynbufout.write(&(dynbufout.getptr()[outcounter-d]),outcounter+c,d);
							c-=d;
							dynbufout.write(&(dynbufout.getptr()[outcounter-d]),outcounter+c,a-c);
						}
						else
							dynbufout.write(&(dynbufout.getptr()[outcounter-d]),outcounter,a);
/*						for(c=0;c<a;c++)
							bufout[outcounter+c]=bufout[outcounter+c%d-d]; //le modulo, selon la RFC, pour qd la longueur depasse la distance, un effet de bouclage apparait */
						outcounter+=a;
					}
				}while(reponse.huff!=256);
			break;
			case 2://decompression sur table dynamique, construction de la table
				hlit=bitstream2int(bufin,bitcounter,5,0)+257;
				bitcounter+=5;
				hdist=bitstream2int(bufin,bitcounter,5,0)+1;
				bitcounter+=5;
				hclen=bitstream2int(bufin,bitcounter,4,0)+4;
				bitcounter+=4;
				for(a=0;a<19;a++) //raz
					tabhclen[a]=0;
				for(a=0;a<hclen;a++)
					tabhclen[ordrhclen[a]]=bitstream2int(bufin,bitcounter+a*3,3,0);
				bitcounter+=hclen*3;
				length2huffman(tabhclen,tabhclen_r,19);
				for(a=0;a<286;a++)
					dynalithuff[a]=0;
				for(a=0;a<30;a++)
					dynadisthuff[a]=0;
				a=0;
				while(a<hlit)
				{
					reponse=readhuff(bufin,bitcounter,tabhclen_r);
					bitcounter+=reponse.bits;
					if (reponse.huff<16)
					{
						dynalithuff[a]=reponse.huff;
						a++;
					}
					if (reponse.huff==16)
					{
						b=bitstream2int(bufin,bitcounter,2,0)+3;
						bitcounter+=2;
						for(c=0;c<b;c++)
							dynalithuff[a+c]=dynalithuff[a-1];
						a+=b;
					}
					if (reponse.huff==17)
					{
						b=bitstream2int(bufin,bitcounter,3,0)+3;
						bitcounter+=3;
						for(c=0;c<b;c++)
							dynalithuff[a+c]=0;
						a+=b;
					}
					if (reponse.huff==18)
					{
						b=bitstream2int(bufin,bitcounter,7,0)+11;
						bitcounter+=7;
						for(c=0;c<b;c++)
							dynalithuff[a+c]=0;
						a+=b;
					}
				}
				length2huffman(dynalithuff,dynalithuff_r,286);
				a=0;
				while(a<hdist)
				{
					reponse=readhuff(bufin,bitcounter,tabhclen_r);
					bitcounter+=reponse.bits;
					if (reponse.huff<16)
					{
						dynadisthuff[a]=reponse.huff;
						a++;
					}
					if (reponse.huff==16)
					{
						b=bitstream2int(bufin,bitcounter,2,0)+3;
						bitcounter+=2;
						for(c=0;c<b;c++)
							dynadisthuff[a+c]=dynadisthuff[a-1];
						a+=b;
					}
					if (reponse.huff==17)
					{
						b=bitstream2int(bufin,bitcounter,3,0)+3;
						bitcounter+=3;
						for(c=0;c<b;c++)
							dynadisthuff[a+c]=0;
						a+=b;
					}
					if (reponse.huff==18)
					{
						b=bitstream2int(bufin,bitcounter,7,0)+11;
						bitcounter+=7;
						for(c=0;c<b;c++)
							dynadisthuff[a+c]=0;
						a+=b;
					}
				}
				length2huffman(dynadisthuff,dynadisthuff_r,30);
				do
				{
					reponse=readhuff(bufin,bitcounter,dynalithuff_r);
					bitcounter+=reponse.bits;
					if (reponse.huff<256)
					{
						v=reponse.huff;
						dynbufout.write(&v,outcounter,1);
//						bufout[outcounter]=reponse.huff;
						outcounter++;
					}
					if (reponse.huff>256)
					{
						a=codelength[reponse.huff-257][0]+bitstream2int(bufin,bitcounter,codelength[reponse.huff-257][1],0);
						bitcounter+=codelength[reponse.huff-257][1];
						reponse=readhuff(bufin,bitcounter,dynadisthuff_r);
						bitcounter+=reponse.bits;
						d=codedist[reponse.huff][0]+bitstream2int(bufin,bitcounter,codedist[reponse.huff][1],0);
						bitcounter+=codedist[reponse.huff][1];
						if (a>d)
						{
							for(c=0;c<a;c+=d)
								dynbufout.write(&(dynbufout.getptr()[outcounter-d]),outcounter+c,d);
							c-=d;
							dynbufout.write(&(dynbufout.getptr()[outcounter-d]),outcounter+c,a-c);
						}
						else
							dynbufout.write(&(dynbufout.getptr()[outcounter-d]),outcounter,a);
/*						for(c=0;c<a;c++)
							bufout[outcounter+c]=bufout[outcounter+c%d-d]; //le modulo, selon la RFC, pour qd la longueur depasse la distance, un effet de bouclage apparait */
						outcounter+=a;
					}
				}while(reponse.huff!=256);
			break;
			default:final=1;// mode 3 ou autre, erreur dans le flux, terminaison brute (avec possibilité de plantage)
			break;
		}
	}while(!final);
	return dynbufout;
}

/************************/
int bitstream2int(unsigned char *bufin,int posi,int len,char reverse)
/************************/
{
	int a,ret=0,off;
	if (reverse)
	{
		off =1<<(len-1);
		for(a=posi;a<posi+len;a++)
		{
			if (bufin[a/8]&(1<<(a%8))) ret+=off;
			off>>=1;
		}
	}
	else
	{
		off=1;
		for(a=posi;a<posi+len;a++)
		{
			if (bufin[a/8]&(1<<(a%8))) ret+=off;
			off<<=1;
		}
	}
	return ret;
}

/************************/
huffcode readhuff(unsigned char *bufin,int posi,huffopti *tab)
/************************/
{
	int a,d=0;
	huffcode b;
	a=1;
	b.huff=-1;
	do
	{
		d=(d<<1)+((bufin[(posi+a-1)/8]&(1<<((posi+a-1)%8)))?1:0);
		if((d>=tab[a].first)&&(d<(tab[a].first+tab[a].len))) b.huff=tab[a].indx[d-tab[a].first];
		a++;
	}while(b.huff==-1);
	b.bits=a-1;
	return b;
}

/************************/
void length2huffman(int *bits,huffopti *tab,int len)
/************************/
{
	int bl_count[33],next_code[33]; //cf RFC 1951, la meme
	int a,b,c;
	c=0;
	for(a=0;a<33;a++)
	{
		bl_count[a]=0;
		next_code[a]=0;
	}
	for(a=0;a<len;a++)
	{
		b=bits[a];
	tab[b].indx[bl_count[b]]=a;
		bl_count[b]++;
		if (c<b) c=b;
	}
	b=0;
	bl_count[0]=0;
	for(a=1;a<=c;a++)
	{
		b=2*(b+bl_count[a-1]);
	tab[a].first=b;
	tab[a].len=bl_count[a];
	}
}
