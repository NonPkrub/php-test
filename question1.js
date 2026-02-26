function sumEvenNumber(args) {
  let sum = 0;
  for (let i = 0; i < args.length; i++) {
    if (args[i] % 2 === 0) {
      sum += args[i];
    }
  }

  return sum;
}
console.log("Test: [1, 2, 3, 4, 5, 6]");
console.log("ผลลัพธ์:", sumEvenNumber([1, 2, 3, 4, 5, 6]));
console.log("\nTest: [1, 3, 5, 7, 9]");
console.log("ผลลัพธ์: " + sumEvenNumber([1, 3, 5, 7, 9]));
console.log("\nTest: [10, 15, 20, 25]");
console.log("ผลลัพธ์: " + sumEvenNumber([10, 15, 20, 25]));
console.log("\nTest: [-4, -3, -2, -1, 0, 1, 2, 3, 4]");
console.log("ผลลัพธ์:" + sumEvenNumber([-4, -3, -2, -1, 0, 1, 2, 3, 4]));
