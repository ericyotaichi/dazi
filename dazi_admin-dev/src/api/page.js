import { get, post, patch } from "@/common/request";

// 輪播圖相關
export function GetCarousel() {
  return get("admin/carousel/get");
}
export function CreateCarousel(image) {
  return post("admin/carousel/create", {
    Data: { Title: "大力簡訊", Image: image },
  });
}
export function UpdateCarousel(id, seq, image) {
  return post("admin/carousel/update", {
    CarouselID: id,
    Data: {
      Title: "大力簡訊",
      Seq: seq,
      Image: image,
    },
  });
}
export function UpdateCarouselSort(data) {
  return post("admin/carousel/seq", data);
}
export function DeleteCarousel(id) {
  return get("admin/carousel/del/" + id);
}

// 公司資訊相關
export function GetCompanyData() {
  return post("admin/column", {
    Data: [
      "about_content",
      "company_address",
      "company_business_item",
      "company_date",
      "company_number",
      "company_phone",
      "company_representative",
    ],
  });
}
export function UpdateCompanyData(data) {
  return patch("admin/column", {
    Data: data,
  });
}

// 最新消息相關
export function GetNewsData() {
  return get("admin/news/get");
}
export function UpdateNewsData({ news_id, title, content }) {
  return post("admin/news/update", {
    Data: {
      NewsID: parseInt(news_id),
      Title: title,
      Content: content,
      Image: "",
    },
  });
}
export function UpdateNewsDataSort(data) {
  return post("admin/news/seq", data);
}
export function CreateNewsData({ title, content }) {
  return post("admin/news/create", {
    Data: {
      Title: title,
      Content: content,
      Image: "",
    },
  });
}
export function DeleteNewsData(id) {
  return get("admin/news/del/" + id);
}
