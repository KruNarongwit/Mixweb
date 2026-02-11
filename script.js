function doGet() {
  initialSetup();
  updateVisitorCount();
  var html = HtmlService.createTemplateFromFile('index').evaluate();
  html.setTitle("รวบผลงานระบบงาน - Workflow Engine");
  html.addMetaTag('viewport', 'width=device-width, initial-scale=1');
  html.setXFrameOptionsMode(HtmlService.XFrameOptionsMode.ALLOWALL);
  return html;
}

function initialSetup() {
  var ss = SpreadsheetApp.getActiveSpreadsheet();
  
  if (!ss.getSheetByName("Config")) {
    var sheet = ss.insertSheet("Config");
    sheet.appendRow(["Key", "Value"]);
    sheet.appendRow(["VisitorCount", "0"]);
  }
  
  if (!ss.getSheetByName("Categories")) {
    var sheet = ss.insertSheet("Categories");
    sheet.appendRow(["ID", "Name", "Order"]);
    sheet.appendRow([1, "บริการครู", 1]);
    sheet.appendRow([2, "บริการนักเรียน", 2]);
    sheet.appendRow([3, "งานบริหาร", 3]);
  }
  
  if (!ss.getSheetByName("Links")) {
    var sheet = ss.insertSheet("Links");
    sheet.appendRow(["ID", "Name", "URL", "CategoryID", "Order", "Clicks", "Icon", "Target"]);
  }
}

function getData() {
  var ss = SpreadsheetApp.getActiveSpreadsheet();
  var configSheet = ss.getSheetByName("Config");
  var catSheet = ss.getSheetByName("Categories");
  var linkSheet = ss.getSheetByName("Links");
  
  var visitorCount = configSheet.getRange(2, 2).getValue();
  
  var cats = [];
  var catData = catSheet.getDataRange().getValues();
  for (var i = 1; i < catData.length; i++) {
    cats.push({id: catData[i][0], name: catData[i][1], order: catData[i][2]});
  }
  
  var links = [];
  var linkData = linkSheet.getDataRange().getValues();
  for (var i = 1; i < linkData.length; i++) {
    var target = (linkData[i].length > 7) ? linkData[i][7] : "iframe";
    links.push({
      id: linkData[i][0], 
      name: linkData[i][1], 
      url: linkData[i][2], 
      catId: linkData[i][3], 
      order: linkData[i][4],
      clicks: linkData[i][5],
      icon: linkData[i][6],
      target: target
    });
  }
  
  return { visitorCount: visitorCount, categories: cats, links: links };
}

function updateVisitorCount() {
  var sheet = SpreadsheetApp.getActiveSpreadsheet().getSheetByName("Config");
  sheet.getRange(2, 2).setValue(sheet.getRange(2, 2).getValue() + 1);
}

function trackClick(id) {
  var sheet = SpreadsheetApp.getActiveSpreadsheet().getSheetByName("Links");
  var data = sheet.getDataRange().getValues();
  for (var i = 1; i < data.length; i++) {
    if (data[i][0] == id) {
      sheet.getRange(i + 1, 6).setValue(data[i][5] + 1);
      break;
    }
  }
}

function saveLink(linkObj) {
  var sheet = SpreadsheetApp.getActiveSpreadsheet().getSheetByName("Links");
  var data = sheet.getDataRange().getValues();
  var found = false;
  
  for (var i = 1; i < data.length; i++) {
    if (data[i][0] == linkObj.id) {
      sheet.getRange(i + 1, 2).setValue(linkObj.name);
      sheet.getRange(i + 1, 3).setValue(linkObj.url);
      sheet.getRange(i + 1, 4).setValue(linkObj.catId);
      sheet.getRange(i + 1, 5).setValue(linkObj.order);
      sheet.getRange(i + 1, 7).setValue(linkObj.icon);
      sheet.getRange(i + 1, 8).setValue(linkObj.target); 
      found = true;
      break;
    }
  }
  
  if (!found) {
    sheet.appendRow([linkObj.id, linkObj.name, linkObj.url, linkObj.catId, linkObj.order, 0, linkObj.icon, linkObj.target]);
  }
  
  return getData();
}

function deleteLink(id) {
  var sheet = SpreadsheetApp.getActiveSpreadsheet().getSheetByName("Links");
  var data = sheet.getDataRange().getValues();
  for (var i = 1; i < data.length; i++) {
    if (data[i][0] == id) {
      sheet.deleteRow(i + 1);
      break;
    }
  }
  return getData();
}

function saveCategory(catObj) {
  var sheet = SpreadsheetApp.getActiveSpreadsheet().getSheetByName("Categories");
  var data = sheet.getDataRange().getValues();
  var found = false;
  
  if(catObj.id) {
    for (var i = 1; i < data.length; i++) {
      if (data[i][0] == catObj.id) {
        sheet.getRange(i + 1, 2).setValue(catObj.name);
        found = true;
        break;
      }
    }
  }
  
  if (!found || !catObj.id) {
    var newId = 1;
    if(data.length > 1) {
       var maxId = 0;
       for(var j=1; j<data.length; j++) {
         if(data[j][0] > maxId) maxId = data[j][0];
       }
       newId = maxId + 1;
    }
    sheet.appendRow([newId, catObj.name, newId]);
  }
  return getData();
}

function deleteCategory(id) {
  var ss = SpreadsheetApp.getActiveSpreadsheet();
  var catSheet = ss.getSheetByName("Categories");
  var linkSheet = ss.getSheetByName("Links");
  
  var data = catSheet.getDataRange().getValues();
  for (var i = 1; i < data.length; i++) {
    if (data[i][0] == id) {
      catSheet.deleteRow(i + 1);
      break;
    }
  }
  
  var lData = linkSheet.getDataRange().getValues();
  for (var i = lData.length - 1; i >= 1; i--) {
    if (lData[i][3] == id) {
      linkSheet.deleteRow(i + 1);
    }
  }
  return getData();
}

function saveOrder(orderList) {
  var sheet = SpreadsheetApp.getActiveSpreadsheet().getSheetByName("Links");
  var data = sheet.getDataRange().getValues();
  
  for (var k = 0; k < orderList.length; k++) {
    var targetId = orderList[k].id;
    var newOrder = orderList[k].order;
    
    for (var i = 1; i < data.length; i++) {
      if (data[i][0] == targetId) {
        sheet.getRange(i + 1, 5).setValue(newOrder);
        break;
      }
    }
  }
}

function resetStats() {
  var ss = SpreadsheetApp.getActiveSpreadsheet();
  ss.getSheetByName("Config").getRange(2, 2).setValue(0);
  
  var linkSheet = ss.getSheetByName("Links");
  var lastRow = linkSheet.getLastRow();
  if(lastRow > 1) {
    linkSheet.getRange(2, 6, lastRow - 1, 1).setValue(0);
  }
  return getData();
}