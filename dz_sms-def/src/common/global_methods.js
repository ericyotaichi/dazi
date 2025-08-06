import Vue from "vue";
import router from "@/router/index";

Vue.prototype.$PageInit = (component, title = "", content = "", image = "") => {
  component.$emit("set-meta", title, content, image);
  component.$nextTick(() => {
    PageReady(title);
  });
};

Vue.prototype.$ReturnErrorPage = () => {
  var meta = document.createElement("meta");
  meta.setAttribute("name", "prerender-status-code");
  meta.content = "404";
  document.getElementsByTagName("head")[0].appendChild(meta);
  router.push("/error_page");
  window.prerenderReady = true;
};

Vue.prototype.$ImageUrl = (item) => {
  return item == "" ? "" : process.env.VUE_APP_BASE_API + item;
};

Vue.prototype.$MoneyFormat = (price) => {
  let val = (price / 1).toFixed(0).replace(".", ",");
  return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
};

Vue.prototype.$PageReady = (title) => {
  PageReady(title);
};

Vue.prototype.$PreLoadImage = (src) => {
  let image_link = document.createElement("link");
  image_link.as = "image";
  image_link.rel = "preload";
  image_link.href = src;
  document.head.appendChild(image_link);
};

Vue.prototype.$LoadAllFont = () => {
  LoadAllFont();
};

Vue.prototype.$GetTextContent = (val, count = 150, end_text = "...") => {
  var msg = val.replace(/<[^>]+>/g, "");
  msg = msg.replace(/[|]*\n/, "");
  msg = msg.replace(/&npsp;/gi, "");
  if (msg.length > count) {
    return msg.slice(0, count) + end_text;
  } else {
    return msg;
  }
};

Vue.prototype.$GetBodyText = () => {
  return GetBodyText();
};

Vue.prototype.$StringToBoolean = (str) => {
  return str == "Y" ? true : false;
};

Vue.prototype.$SplitAndFilterNumbers = (input_string) => {
  let tmp_string = input_string;
  //檢查是否有包含- 移除掉
  tmp_string = tmp_string.replaceAll("-", "");

  //檢查號碼有沒有+886改為886
  tmp_string = tmp_string.replaceAll("+886", "886");

  // 所有不是數字的都當作切割字元
  const splitArray = tmp_string.split(/[^0-9]+/);
  // 移除空白內容
  let filtered_array = splitArray.filter((item) => item.trim() !== "");

  //檢查是否有9開頭且號碼為9碼，改為09
  filtered_array.forEach((item, item_index) => {
    if (item.indexOf("9") == 0 && item.length == 9) {
      filtered_array[item_index] = 0 + item;
    }
  });
  const duplicate_count = countAllDuplicates(filtered_array);
  filtered_array = [...new Set(filtered_array)];

  return { number_list: filtered_array, duplicate_count: duplicate_count };
};

function PageReady() {
  CheckFontLoad();
  window.prerenderReady = true;
}

function LoadAllFont() {
  if (
    document.head.querySelectorAll(
      '[href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Noto+Sans+TC:wght@100;300;400;500;700;900&display=swap"]'
    ).length <= 0
  ) {
    let css_link = document.createElement("link");
    css_link.href =
      "https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Noto+Sans+TC:wght@100;300;400;500;700;900&display=swap";
    css_link.rel = "stylesheet";
    css_link.type = "text/css";
    document.head.appendChild(css_link);
  }
}

function LoadFont(text) {
  if (
    document.head.querySelectorAll(
      '[href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Noto+Sans+TC:wght@100;300;400;500;700;900&display=swap"]'
    ).length <= 0
  ) {
    let en_font_link = document.createElement("link");
    en_font_link.href =
      "https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap&text=" +
      encodeURIComponent(text);
    en_font_link.rel = "stylesheet";
    en_font_link.type = "text/css";
    document.head.appendChild(en_font_link);

    let zh_font_link = document.createElement("link");
    zh_font_link.href =
      "https://fonts.googleapis.com/css2?family=Noto+Sans+TC:wght@100;300;400;500;700;900&display=swap&text=" +
      encodeURIComponent(text);
    zh_font_link.rel = "stylesheet";
    zh_font_link.type = "text/css";
    document.head.appendChild(zh_font_link);
  }
}

function GetBodyText() {
  let str = document.body.innerText;
  let uniqueChars = "";
  for (let i = 0; i < str.length; i++) {
    if (str.charAt(i) !== " " && uniqueChars.indexOf(str.charAt(i)) === -1) {
      uniqueChars += str[i];
    }
  }
  uniqueChars = uniqueChars.replace(/\s/g, "");
  str = [...new Set(uniqueChars)].join("");

  str = str.replace(
    /(?:[\u2700-\u27bf]|(?:\ud83c[\udde6-\uddff]){2}|[\ud800-\udbff][\udc00-\udfff]|[\u0023-\u0039]\ufe0f?\u20e3|\u3299|\u3297|\u303d|\u3030|\u24c2|\ud83c[\udd70-\udd71]|\ud83c[\udd7e-\udd7f]|\ud83c\udd8e|\ud83c[\udd91-\udd9a]|\ud83c[\udde6-\uddff]|\ud83c[\ude01-\ude02]|\ud83c\ude1a|\ud83c\ude2f|\ud83c[\ude32-\ude3a]|\ud83c[\ude50-\ude51]|\u203c|\u2049|[\u25aa-\u25ab]|\u25b6|\u25c0|[\u25fb-\u25fe]|\u00a9|\u00ae|\u2122|\u2139|\ud83c\udc04|[\u2600-\u26FF]|\u2b05|\u2b06|\u2b07|\u2b1b|\u2b1c|\u2b50|\u2b55|\u231a|\u231b|\u2328|\u23cf|[\u23e9-\u23f3]|[\u23f8-\u23fa]|\ud83c\udccf|\u2934|\u2935|[\u2190-\u21ff])/g,
    ""
  );
  return str;
}

function CheckFontLoad() {
  const links = document.head.querySelectorAll("link");
  let font_loaded = false;
  links.forEach((link) => {
    link.href.indexOf("css2?family=") != -1 ? (font_loaded = true) : "";
  });
  if (font_loaded) {
    LoadAllFont();
  } else {
    const body_text = GetBodyText();
    body_text != "" ? LoadFont(body_text) : "";
  }
}

function countAllDuplicates(arr) {
  const countMap = {};
  let duplicatesCount = 0;

  // 遍歷陣列，更新元素出現的次數
  arr.forEach((element) => {
    countMap[element] = (countMap[element] || 0) + 1;
    if (countMap[element] > 1) {
      duplicatesCount++;
    }
  });

  return duplicatesCount;
}
