import { get, post } from "@/common/request.js";

export function GetCarouselData() {
  return get("carousel");
}

export function GetNewsData() {
  return get("news");
}

export function GetAboutData() {
  return post("column", {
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

export function getHomePageData() {
  var carousel = get("carousel");
  var news = get("news");

  let promise_list = [carousel, news];

  return Promise.all(GetPromise(promise_list)).then(
    (res) => {
      if (promise_list.length == res.length) {
        return res;
      }
    },
    (err) => console.log(err)
  );
}

function GetPromise(promiseList) {
  return promiseList.map((promise) => promise.then((res) => res));
}
