import { getDocument, GlobalWorkerOptions } from "../../../pdfjs-5.4.54-dist/build/pdf.mjs";
import { createCanvaFromPdfPage } from "./dom.js";

export function getFileInfo(cnt, selectfile_id, justificatif) {
  var fileInput = document.getElementById(justificatif + cnt);

  var message = "";
  if ("files" in fileInput) {
    if (fileInput.files.length == 0) {
      message = "Please browse for one or more files.";
    } else {
      for (var i = 0; i < fileInput.files.length; i++) {
        var file = fileInput.files[i];
        if ("name" in file) {
          message += file.name;
        } else {
          message += file.fileName;
        }
        if ("size" in file) {
          message += " <br>" + (file.size / 1000000).toFixed(2) + " MB";
        } else {
          message += "<br> " + (file.fileSize / 1000000).toFixed(2) + " MB";
        }
        if ("mediaType" in file) {
          message += " - type: " + file.mediaType;
        }
      }
    }
  } else if (fileInput.value == "") {
    message += "Please browse for one or more files.";
    message += "<br />Use the Control or Shift key for multiple selection.";
  } else {
    message += "Your browser doesn't support the files property!";
    message += "<br />The path of the selected file: " + fileInput.value;
  }

  document.getElementById(selectfile_id + cnt).value = message;
}

export async function formatPdfToImage(file){
  GlobalWorkerOptions.workerSrc = document.location.origin + '/assets/pdfjs-5.4.54-dist/build/pdf.worker.mjs';

  const files = [];
  const loadingTask = getDocument(file);
  const pdf = await loadingTask.promise;
  const numberOfPages = pdf.numPages;
  for (let i = 0; i < numberOfPages; i++) {
    const page = await pdf.getPage(i + 1);
    const { canvas, context, viewport } = createCanvaFromPdfPage(page);
    const renderContext = {
      canvasContext: context,
      viewport: viewport,
    };
    await page.render(renderContext).promise;
    const file = await new Promise((resolve) => {
      canvas.toBlob((blob) => {
        const file = new File([blob], `page${i + 1}.jpeg`, {
          type: "image/jpeg",
        });
        resolve(file);
      }, "image/jpeg");
    });
    files.push(file);
  }

  return files;
}
