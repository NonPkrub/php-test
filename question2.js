function maxOfThree(arr) {
  let max1 = -Infinity;
  let max2 = -Infinity;
  let max3 = -Infinity;
  let min1 = Infinity;
  let min2 = Infinity;

  for (let i = 0; i < arr.length; i++) {
    if (arr[i] > max1) {
      max3 = max2;
      max2 = max1;
      max1 = arr[i];
    } else if (arr[i] > max2) {
      max3 = max2;
      max2 = arr[i];
    } else if (arr[i] > max3) {
      max3 = arr[i];
    }

    if (arr[i] < min1) {
      min2 = min1;
      min1 = arr[i];
    } else if (arr[i] < min2) {
      min2 = arr[i];
    }
  }

  const resultMax = max1 * max2 * max3;
  const resultMin = min1 * min2 * max1;

  return Math.max(resultMax, resultMin);
}

console.log("Test: [1, 2, 3, 4, 5]");
console.log("ผลลัพธ์:", maxOfThree([1, 2, 3, 4, 5]));

console.log("\nTest: [-10, -5, 1, 2, 3]");
console.log("ผลลัพธ์:", maxOfThree([-10, -5, 1, 2, 3]));

console.log("\nTest: [3, -10, 5, -5, 1, 2]");
console.log("ผลลัพธ์:", maxOfThree([3, -10, 5, -5, 1, 2]));

console.log("\nTest: [-10, -10, 1, 3, 2]");
console.log("ผลลัพธ์:", maxOfThree([-10, -10, 1, 3, 2]));

console.log("\nTest: [-5, -4, -3, -2, -1]");
console.log("ผลลัพธ์:", maxOfThree([-5, -4, -3, -2, -1]));
