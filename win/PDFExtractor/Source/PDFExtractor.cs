using System;
using System.IO;
using System.Drawing;
using System.Drawing.Imaging;
using System.Configuration;
using System.Windows.Forms;
using System.Runtime.InteropServices;
using System.Reflection;

class PDFExtractor{
	[STAThread]
	static int Main(string[] args)
    {

        #region Settings
        AppSettingsReader appSettings = new AppSettingsReader();
        int jpgBigImageMaxSize = (int)appSettings.GetValue("jpgBigImageMaxSize", typeof(int));
        int jpgSmallImageMaxSize = (int)appSettings.GetValue("jpgSmallImageMaxSize", typeof(int));
        bool VO_optimize = (bool)appSettings.GetValue("VO_optimize", typeof(bool));
        Int64 JPEGQuality= (Int64)appSettings.GetValue("JPEGQuality", typeof(Int64));
        #endregion


        #region Traitement des arguments
        // Arguments : inputFile idPDF outputDir [outputErrorFile]
        String inputFile = "";
        String idPDF = "";
        String outputDir = "";
        String errorFile= "";
        TextWriter outStream = null;
        TextWriter errStream = null;


        // Error redirection on Console by default
        Console.SetError(Console.Out);

        if (args.Length < 3)
        {
            Console.Error.WriteLine("Bad argument number. 3 at least required {0} found", args.Length);
            Console.Error.WriteLine("Usage : PDFExtractor.exe -i inputFile -id idPDF -o outputDirectory [options]"); 
            return 0;
        }

        //foreach (String myArg in args)
        for( int i=0; i<args.Length; i+=2 )
        {
            if (args[i].StartsWith("-") == false || i+1 == args.Length )
            {
                Console.Error.WriteLine("Bad argument format : {0}. Usage : -paramName paramValue", args[i] );
                return 0;
            }

            String argName = args[i].Substring(1);
            String argValue = args[i + 1];

            /*int separatorPosition= myArg.IndexOf( "=" );
            if (myArg.StartsWith("-") == false || separatorPosition == -1 )
            {
                Console.Error.WriteLine("Bad argument format : {0}. Usage : -paramName=paramValue", myArg);
                return 0;
            }

            String argName= myArg.Substring(1,separatorPosition -1);
            String argValue= myArg.Substring( separatorPosition + 1 );*/

            switch (argName)
            { 
                case "inputfile":
                case "i":
                case "input":
                    inputFile = argValue;
                    break;
                case "idpdf":
                case "p":
                case "id":
                    idPDF = argValue;
                    break;
                case "outputdir":
                case "o":
                case "output":
                    outputDir = argValue;
                    break;
                case "errorfile":
                case "error":
                case "e":
                    errorFile = argValue;
                    break;
                case "quality":
                case "q":
                    JPEGQuality = Convert.ToInt64(argValue);
                    break;
                case "maximagesize":
                case "bsize":
                    jpgBigImageMaxSize = Convert.ToInt32(argValue);
                    break;
                case "maxthumbsize":
                case "tsize":
                    jpgSmallImageMaxSize = Convert.ToInt32(argValue);
                    break;
                case "optimize":
                case "optimizevo":
                    if (argValue == "true" || argValue == "1")
                    { VO_optimize = true; }
                    else
                        VO_optimize = false;
                    break;
                default:
                    Console.Error.WriteLine("Unknown argument : {0}", argName);
                    return 0;
            }
        }

        // Checks needed args
        if( inputFile.Length == 0 || outputDir.Length == 0 || idPDF.Length == 0 )
        {
            Console.Error.WriteLine("Arguments error : inputfile idpdf outputdir needed");
            Console.Error.WriteLine("Usage : PDFExtractor.exe -i inputFile -id idPDF -o outputDirectory [options]");
            return 0;
        }
        
        // Checks input file
        if (!File.Exists(inputFile))
        {
            Console.Error.WriteLine("Invalid FilePath : {0}", inputFile);
            return 0;
        }

        // Check if output director exists and create it if have to
        if (!Directory.Exists(outputDir))
        {
            try
            {
                Directory.CreateDirectory(outputDir);
            }
            catch (Exception ex)
            {
                Console.Error.WriteLine("Output directory creation : {0}", ex.ToString());
                return 0;
            }

        }

        // Error file creation if specified (output Console default)
        if( errorFile.Length > 0 )
        {
            try
            {
                errStream = new StreamWriter(errorFile);
                Console.SetError(errStream);
            }
            catch (Exception ex)
            {
                Console.Error.WriteLine("Exception cought, could not create error file : {0}", ex.ToString());
            }
        }

        // Redirects Console standard output to a log file
        try
        {
            outStream = new StreamWriter(outputDir + "\\PDFExtractor.log");
            Console.SetOut(outStream);
        }
        catch (Exception ex)
        {
            Console.Error.WriteLine("Exception cought, could not create log file : {0}", ex.ToString());
        }

        #endregion


        #region Acrobat objects
        Type AcrobatAppType;
        Acrobat.CAcroApp acroApp;
        try
        {
            AcrobatAppType = Type.GetTypeFromProgID("AcroExch.App");
            acroApp = (Acrobat.CAcroApp)Activator.CreateInstance(AcrobatAppType);
            acroApp.Hide();
        }
        catch (  System.Runtime.InteropServices.COMException ex )
        {
            Console.Error.WriteLine("EXCEPTION COM {0}", ex.ToString());
            return 0;
        }
        Acrobat.CAcroPDDoc pdfDoc;
		Acrobat.CAcroPDPage pdfPage;
		Acrobat.CAcroRect pdfRect;
		Acrobat.CAcroPoint pdfPoint;
        #endregion


        #region Codecs and encoders initialisation
        ImageCodecInfo myImageCodecInfo;
        Encoder myEncoder;
        EncoderParameter myEncoderParameter;
        EncoderParameters myEncoderParameters;
        myImageCodecInfo = GetEncoderInfo("image/jpeg");
        myEncoder = Encoder.Quality;
        myEncoderParameter = new EncoderParameter(myEncoder, JPEGQuality);
        myEncoderParameters = new EncoderParameters();
        myEncoderParameters.Param[0] = myEncoderParameter;
        #endregion

        // Writes logfile header : commandline + options value
        Console.Out.WriteLine("========= PDFExtractor start =========");
        Console.Out.WriteLine("COMMANDLINE : {0}", string.Join(" ", args));
        Console.Out.WriteLine("OPTIONS :");
        Console.Out.WriteLine("- Error file : {0}", (errorFile.Length > 0)?errorFile:"No");
        Console.Out.WriteLine("- JPGQuality : {0}", JPEGQuality);
        Console.Out.WriteLine("- Max image size : {0}", jpgBigImageMaxSize);
        Console.Out.WriteLine("- Max thumbnail size : {0}", jpgSmallImageMaxSize);
        Console.Out.WriteLine("- VO optimize : {0}", VO_optimize?"true":"no");
        Console.Out.WriteLine("\n\n");


        try
        {
            pdfDoc = new Acrobat.AcroPDDocClass();
            Boolean ret = pdfDoc.Open(inputFile);
            if (ret == false)
            {
                throw new FileNotFoundException();
            }

            #region Re enregistrement de la VO en PDF optimisé
            String optimizedInputFile;
            // Tentative pour le réenregistrer en optimisé
            if (VO_optimize)
            {
                // Re enregistrement de la VO en version optimisée
                optimizedInputFile = outputDir + "\\" + idPDF + ".pdf";
                Boolean retSave = pdfDoc.Save((short)Acrobat.PDSaveFlags.PDSaveFull + (short)Acrobat.PDSaveFlags.PDSaveCollectGarbage + (short)Acrobat.PDSaveFlags.PDSaveLinearized, optimizedInputFile);
                if (retSave == false)
                {
                    throw new Exception( "Unable to open PDDoc. Return value : " + retSave );
                }
                else Console.Out.WriteLine("- Original file optimized : Done");

                // Fermeture du 1er pour ouvrir la version optimisée
                pdfDoc.Close();
                ret = pdfDoc.Open(optimizedInputFile);
                if (ret == false)
                {
                    throw new Exception( "Unable to open optimized copy." );
                }
            }
            else
            {
                optimizedInputFile = inputFile;
                Console.Out.WriteLine("- Original file optimized : Skiped");
            }

            #endregion

            // Combien on a de pages
            int pageCount = pdfDoc.GetNumPages();
            Console.Out.WriteLine("Starting pages treatment : {1} pages found in {0}", optimizedInputFile, pageCount);
            //if (pageCount > 10) pageCount = 10;// On ne traite que 3 pages max pour tester
            // Page 1391 marche pas (pageNum=1390)
            
            //for (int pageNum = 1312; pageNum < 1313; pageNum++)
            for (int pageNum = 0; pageNum < pageCount; pageNum++) 
            {
                // output files path
                string pageBigImage = outputDir + "\\" + idPDF + "_" + (pageNum + 1) + "b.jpg";
                string pageSmallImage = outputDir + "\\" + idPDF + "_" + (pageNum + 1) + ".jpg";
                string pagePDF = outputDir + "\\" + idPDF + "_" + (pageNum + 1) + ".pdf";
                string pageTXT = outputDir + "\\" + idPDF + "_" + (pageNum + 1) + ".txt";
                

                Console.Out.WriteLine("\n\n========= Processing page {0}  ===========", (pageNum + 1));
                // Extracts page from Doc and create PDF page file
                Object jsAcroObj = pdfDoc.GetJSObject();
                Type T = jsAcroObj.GetType();


                // Invokes Javascript Object "Extract Pages" method
                try
                {
                    object[] ExtractPagesParam = { pageNum, pageNum, pagePDF };
                    T.InvokeMember("extractPages", BindingFlags.InvokeMethod | BindingFlags.Public | BindingFlags.Instance, null, jsAcroObj, ExtractPagesParam);
                    Console.Out.WriteLine("- Export PDF complete... " + pagePDF);
                }
                catch (Exception ex)
                {
                    Console.Error.WriteLine("Exception caught while extracting page : {0}", ex.ToString());
                }
                
                // Instances an CAcroPDPage object
                pdfPage = (Acrobat.CAcroPDPage)pdfDoc.AcquirePage(pageNum);
                
                #region Recuperation des textes a partir du pdfPage
                // Creates a page hilite list and adds all (32767 value is short max value) texts
                Acrobat.AcroHiliteList hilite = (Acrobat.AcroHiliteList)Activator.CreateInstance(Type.GetTypeFromProgID("AcroExch.HiliteList"));
                hilite.Add(0,32767);
                
                // Gets Text list of the current page
                Acrobat.AcroPDTextSelect obj = (Acrobat.AcroPDTextSelect)pdfPage.CreatePageHilite(hilite);
                
                if (obj != null)
                {
                    
                    // Number of texts (ie words) of the page
                    int nbTxt = obj.GetNumText();
                    // String of all texts of the page
                    String pageText = "";
                    

                    using (System.IO.StreamWriter file = new System.IO.StreamWriter(pageTXT))
                    {
                        for (int i = 0; i < nbTxt; i++)
                        {
                            pageText += obj.GetText(i);
                        }
                        file.WriteLine(pageText);
                    }

                    // Log
                    Console.Out.WriteLine("- Generated text file ({0} text found)... {1}", nbTxt, pageTXT);

                    //Console.Write( "Text de la page : {0}", pageText );
                    obj = null;
                }
                else
                {
                    
                    Console.Error.WriteLine("PAGE {0} : TextSelect null, no text file", pageNum);
                    
                } 
                hilite = null;
                #endregion

                #region Images generation
                
                pdfPoint = (Acrobat.CAcroPoint)pdfPage.GetSize();
                pdfRect = (Acrobat.CAcroRect)Microsoft.VisualBasic.Interaction.CreateObject("AcroExch.Rect", "");
                pdfRect.Left = 0;
                pdfRect.right = (short)(pdfPoint.x * 2);
                pdfRect.Top = 0;
                pdfRect.bottom = (short)(pdfPoint.y * 2);

                // Render to clipboard, scaled by 100 percent (ie. original size)
                // Even though we want a smaller image, better for us to scale in .NET
                // than Acrobat as it would greek out small text
                // see http://www.adobe.com/support/techdocs/1dd72.htm
                try
                {    
                    pdfPage.CopyToClipboard(pdfRect, 0, 0, 200);
                }
                catch (System.Runtime.InteropServices.COMException ex)
                {
                    Console.Error.WriteLine("EXCEPTION COM {0}", ex.ToString());
                }
                IDataObject clipboardData = Clipboard.GetDataObject(); 
                if (clipboardData.GetDataPresent(DataFormats.Bitmap))
                {
                    
                    // Petit calcul pour générer le JPEG a la bonne taille :
                    int bigImageWidth = jpgBigImageMaxSize;
                    int bigImageHeight = jpgBigImageMaxSize;
                    int smallImageWidth = jpgSmallImageMaxSize;
                    int smallImageHeight = jpgSmallImageMaxSize;
                    if (pdfPoint.x < pdfPoint.y)
                    {
                        
                        bigImageWidth = (int)(jpgBigImageMaxSize * pdfPoint.x / pdfPoint.y);
                        smallImageWidth = (int)(jpgSmallImageMaxSize * pdfPoint.x / pdfPoint.y);
                    }
                    else
                    {
                        
                        bigImageHeight = (int)(jpgBigImageMaxSize * pdfPoint.y / pdfPoint.x);
                        smallImageHeight = (int)(jpgSmallImageMaxSize * pdfPoint.y / pdfPoint.x);
                    }
                    // On va s'occuper de faire le rendu via GDI
                    Bitmap pdfBitmap = (Bitmap)clipboardData.GetData(DataFormats.Bitmap);
                    if (pdfBitmap != null)
                    {
                        Image pdfImage = pdfBitmap.GetThumbnailImage(bigImageWidth, bigImageHeight, null, IntPtr.Zero);
                        Image pdfSmallImage = pdfBitmap.GetThumbnailImage(smallImageWidth, smallImageHeight, null, IntPtr.Zero);
                        pdfImage.Save(pageBigImage, myImageCodecInfo, myEncoderParameters);
                        Console.WriteLine("- Generated page image... {0}", pageBigImage);
                        pdfSmallImage.Save(pageSmallImage, myImageCodecInfo, myEncoderParameters);
                        Console.WriteLine("- Generated page thumbnail... {0}", pageSmallImage);
                        pdfBitmap.Dispose();
                    }
                    else
                    {
                        Console.Out.WriteLine("PAGE {0} : pdfBitmap null, unable to export images (Ctrl-A = no selection) by first method...", pageNum);

                        // 1st method failed, now we try to open pdf file of the current page and save it as jpg
                        Acrobat.CAcroPDDoc pdfDocFromPage;
                        pdfDocFromPage = new Acrobat.AcroPDDocClass();
                        Boolean openResult_pdfPage = pdfDocFromPage.Open(pagePDF);
                        if (openResult_pdfPage == false)
                        {
                            throw new FileNotFoundException();
                        }

                        Object jsAcroObjPage = pdfDocFromPage.GetJSObject();
                        Type Tpage = jsAcroObjPage.GetType();
                        
                        string tmpFile = outputDir + "\\tmp" + pageNum + ".png";
                        object[] saveAsJPGParam = { tmpFile, "com.adobe.acrobat.png" };
                        Tpage.InvokeMember("saveAs", BindingFlags.InvokeMethod | BindingFlags.Public | BindingFlags.Instance, null, jsAcroObjPage, saveAsJPGParam);

                        pdfDocFromPage.Close();
                        Marshal.ReleaseComObject(pdfDocFromPage);
                        Tpage = null;

                        if (!File.Exists(tmpFile))
                        {
                            Console.Error.WriteLine("PAGE {0} : unable to save as jpg", pageNum);
                            // Not necessary to continue on this pdf
                            pageNum = pageCount;
                        }
                        else 
                        {
                            pdfBitmap = (Bitmap)Bitmap.FromFile(tmpFile);
                            Image pdfImage = pdfBitmap.GetThumbnailImage(bigImageWidth, bigImageHeight, null, IntPtr.Zero);
                            Image pdfSmallImage = pdfBitmap.GetThumbnailImage(smallImageWidth, smallImageHeight, null, IntPtr.Zero);
                            pdfImage.Save(pageBigImage, myImageCodecInfo, myEncoderParameters);
                            Console.WriteLine("- Generated page image (2nd method)... {0}", pageBigImage);
                            pdfSmallImage.Save(pageSmallImage, myImageCodecInfo, myEncoderParameters);
                            Console.WriteLine("- Generated page thumbnail (2nd method)... {0}", pageSmallImage);
                            pdfBitmap.Dispose();
                            File.Delete(tmpFile);
                        }

                    }

                }
                #endregion

                Marshal.ReleaseComObject(pdfPage);
                Marshal.ReleaseComObject(pdfPoint);
                Marshal.ReleaseComObject(pdfRect);

            }
            pdfDoc.Close();
            Marshal.ReleaseComObject(pdfDoc);
            
        }
        catch (System.Runtime.InteropServices.COMException ex)
        {
            Console.WriteLine("EXCEPTION COM {0}", ex.ToString());
        }
        catch (System.Exception ex)
        {
            Console.Write(ex.ToString());
        }
        
        acroApp.CloseAllDocs();
        acroApp.Exit();

        if( outStream != null) outStream.Close();
        if (errStream != null) errStream.Close();

        // Pour ne pas fermer automatiquement la console
        //Console.ReadKey(true);
        return 0;
	}
    private static ImageCodecInfo GetEncoderInfo(String mimeType){
        int j;
        ImageCodecInfo[] encoders;
        encoders = ImageCodecInfo.GetImageEncoders();
        for (j = 0; j < encoders.Length; ++j){
            if (encoders[j].MimeType == mimeType)
                return encoders[j];
        }
        return null;
    }

}
